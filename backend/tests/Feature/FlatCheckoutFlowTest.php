<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\SiteSetting;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FlatCheckoutFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private PaymentMethod $manualMethod;
    private Template $template;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'is_active' => true,
        ]);

        SiteSetting::set('site_name', 'SapaTamu');
        SiteSetting::set('invitation_price', '99000');

        $this->manualMethod = PaymentMethod::create([
            'name' => 'Transfer Manual BCA',
            'code' => 'manual_transfer',
            'type' => 'manual',
            'is_active' => true,
            'config' => [
                'bank_name' => 'BCA',
                'account_number' => '1234567890',
                'account_holder' => 'SapaTamu',
            ],
        ]);

        $this->template = Template::create([
            'name' => 'Emerald Garden',
            'slug' => 'emerald-garden',
            'view_path' => 'templates.default',
            'is_active' => true,
        ]);
    }

    public function test_landing_page_renders_without_package_links(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Rp 99.000');
        $response->assertDontSee('#paket');
    }

    public function test_customer_create_invitation_then_pay_per_invitation_and_publish(): void
    {
        Storage::fake('public');

        // 1. Daftar akun (auto login)
        $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('customer.dashboard'));

        $customer = User::where('email', 'budi@example.com')->firstOrFail();

        // Dashboard customer & admin merender tanpa error
        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee('Budi Santoso');

        $this->actingAs($this->admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Tarif Aktif Per Undangan');

        // 2. Buka navigasi Undangan & klik Buat Undangan
        $this->actingAs($customer)
            ->get(route('customer.invitations.index'))
            ->assertOk()
            ->assertSee('Buat undangan');

        $this->actingAs($customer)
            ->get(route('customer.invitations.create'))
            ->assertOk()
            ->assertSee('Emerald Garden')
            ->assertSee('Simpan & Lanjut Pembayaran');

        // 3. Simpan undangan -> jadi draft & langsung diarahkan ke pembayaran untuk undangan tersebut
        $storeInvitation = $this->actingAs($customer)->post(route('customer.invitations.store'), [
            'title' => 'Budi & Ani',
            'slug' => 'budi-ani',
            'template_id' => $this->template->id,
        ]);

        $invitation = Invitation::where('slug', 'budi-ani')->firstOrFail();
        $this->assertSame('draft', $invitation->status);

        $storeInvitation->assertRedirect(route('customer.checkout.index', ['invitation' => $invitation->id]));

        // Tidak bisa publish sebelum bayar
        $this->actingAs($customer)
            ->post(route('customer.invitations.publish', $invitation))
            ->assertRedirect(route('customer.checkout.index', ['invitation' => $invitation->id]));

        // 4. Halaman pembayaran menampilkan undangan dan harga flat
        $this->actingAs($customer)
            ->get(route('customer.checkout.index', ['invitation' => $invitation->id]))
            ->assertOk()
            ->assertSee('Budi & Ani')
            ->assertSee('Rp 99.000')
            ->assertSee('Transfer Manual BCA');

        // 5. Buat pembayaran untuk undangan tersebut
        $storePayment = $this->actingAs($customer)->post(route('customer.checkout.store'), [
            'invitation_id' => $invitation->id,
            'payment_method_id' => $this->manualMethod->id,
        ]);

        $payment = Payment::where('invitation_id', $invitation->id)->firstOrFail();
        $this->assertNull($payment->package_id);
        $this->assertSame($customer->id, $payment->user_id);
        $this->assertSame(99000, $payment->amount);
        $this->assertSame('pending', $payment->status);
        $this->assertStringStartsWith('PAY-', $payment->reference);

        $storePayment->assertRedirect(route('customer.checkout.show', $payment));

        // Cegah duplikat pending untuk undangan yang sama
        $this->actingAs($customer)->post(route('customer.checkout.store'), [
            'invitation_id' => $invitation->id,
            'payment_method_id' => $this->manualMethod->id,
        ])->assertRedirect(route('customer.checkout.show', $payment));
        $this->assertSame(1, Payment::where('invitation_id', $invitation->id)->count());

        // Customer lain tidak bisa akses pembayaran ini
        $otherCustomer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
        ]);
        $this->actingAs($otherCustomer)
            ->get(route('customer.checkout.show', $payment))
            ->assertForbidden();

        // 6. Upload bukti pembayaran
        $proofFile = UploadedFile::fake()->image('bukti.jpg');
        $this->actingAs($customer)->post(route('customer.checkout.proof', $payment), [
            'proof' => $proofFile,
        ])->assertRedirect(route('customer.checkout.show', $payment));

        $payment->refresh();
        $this->assertNotNull($payment->proof_path);
        $this->assertNotNull($payment->paid_at);
        Storage::disk('public')->assertExists($payment->proof_path);

        // 7. Admin verifikasi pembayaran
        $this->actingAs($this->admin)
            ->get(route('admin.payments.index', ['status' => 'pending']))
            ->assertOk()
            ->assertSee('Budi & Ani');

        $this->actingAs($this->admin)
            ->get(route('admin.payments.show', $payment))
            ->assertOk()
            ->assertSee($payment->reference);

        $this->actingAs($this->admin)
            ->patch(route('admin.payments.verify', $payment))
            ->assertRedirect(route('admin.payments.index'));

        $payment->refresh();
        $this->assertSame('verified', $payment->status);
        $this->assertSame($this->admin->id, $payment->verified_by);

        // 8. Lengkapi builder & publikasikan undangan pertama
        $this->actingAs($customer)->put(route('customer.invitations.couple.update', $invitation), [
            'groom_name' => 'Budi Santoso',
            'bride_name' => 'Ani Wijaya',
        ])->assertRedirect();

        $this->actingAs($customer)
            ->post(route('customer.invitations.publish', $invitation))
            ->assertRedirect();

        $invitation->refresh();
        $this->assertSame('published', $invitation->status);

        $this->get(route('public.invitation', 'budi-ani'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Ani Wijaya');

        // 9. Buat undangan kedua -> harus bayar lagi per undangan
        $storeSecond = $this->actingAs($customer)->post(route('customer.invitations.store'), [
            'title' => 'Undangan Kedua',
            'slug' => 'undangan-kedua',
            'template_id' => $this->template->id,
        ]);

        $secondInvitation = Invitation::where('slug', 'undangan-kedua')->firstOrFail();
        $storeSecond->assertRedirect(route('customer.checkout.index', ['invitation' => $secondInvitation->id]));

        $this->actingAs($customer)
            ->post(route('customer.invitations.publish', $secondInvitation))
            ->assertRedirect(route('customer.checkout.index', ['invitation' => $secondInvitation->id]));
    }

    public function test_zero_price_allows_creating_and_publishing_without_manual_payment(): void
    {
        $this->actingAs($this->admin)->put(route('admin.settings.update'), [
            'site_name' => 'SapaTamu',
            'invitation_price' => '0',
        ])->assertRedirect();

        $customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
        ]);

        $response = $this->actingAs($customer)->post(route('customer.invitations.store'), [
            'title' => 'Undangan Gratis',
            'slug' => 'undangan-gratis',
            'template_id' => $this->template->id,
        ]);

        $response->assertRedirect(route('customer.invitations.index'));

        $invitation = Invitation::where('slug', 'undangan-gratis')->firstOrFail();
        $payment = Payment::where('invitation_id', $invitation->id)->firstOrFail();
        $this->assertSame('verified', $payment->status);
        $this->assertSame(0, $payment->amount);

        $this->actingAs($customer)
            ->post(route('customer.invitations.publish', $invitation))
            ->assertRedirect();

        $this->assertSame('published', $invitation->fresh()->status);
    }

    public function test_admin_can_reject_pending_payment(): void
    {
        $customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
        ]);
        $invitation = Invitation::create([
            'user_id' => $customer->id,
            'title' => 'Andi & Rina',
            'slug' => 'andi-rina',
            'status' => 'draft',
        ]);
        $payment = Payment::create([
            'user_id' => $customer->id,
            'invitation_id' => $invitation->id,
            'package_id' => null,
            'payment_method_id' => $this->manualMethod->id,
            'amount' => 99000,
            'status' => 'pending',
            'reference' => 'PAY-REJECT01',
        ]);

        $this->actingAs($this->admin)
            ->patch(route('admin.payments.reject', $payment), ['notes' => 'Bukti tidak jelas'])
            ->assertRedirect(route('admin.payments.index'));

        $payment->refresh();
        $this->assertSame('rejected', $payment->status);
        $this->assertSame('Bukti tidak jelas', $payment->notes);
    }

    public function test_admin_can_update_invitation_price_from_packages_page(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.packages.index'))
            ->assertOk()
            ->assertSee('Harga Undangan')
            ->assertSee('Rp 99.000')
            ->assertDontSee('Exclusive');

        $this->actingAs($this->admin)
            ->put(route('admin.packages.update-price'), ['invitation_price' => 149000])
            ->assertRedirect();

        $this->assertSame('149000', SiteSetting::get('invitation_price'));

        $customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
        ]);

        $this->actingAs($customer)
            ->get(route('customer.invitations.create'))
            ->assertOk()
            ->assertSee('Rp 149.000');

        $this->actingAs($customer)->post(route('customer.invitations.store'), [
            'title' => 'Tari & Reza',
            'slug' => 'tari-reza',
            'template_id' => $this->template->id,
        ])->assertRedirect();

        $invitation = Invitation::where('slug', 'tari-reza')->firstOrFail();

        $this->actingAs($customer)->post(route('customer.checkout.store'), [
            'invitation_id' => $invitation->id,
            'payment_method_id' => $this->manualMethod->id,
        ])->assertRedirect();

        $payment = Payment::where('invitation_id', $invitation->id)->firstOrFail();
        $this->assertSame(149000, $payment->amount);
    }

    public function test_all_six_templates_render_on_public_invitation_and_admin_templates_index(): void
    {
        $customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
            'is_active' => true,
        ]);

        $views = [
            'Emerald Garden' => 'templates.emerald-garden',
            'Rose Blush' => 'templates.rose-blush',
            'Midnight Gold' => 'templates.midnight-gold',
            'Rustic Olive' => 'templates.rustic-olive',
            'Pure Minimal' => 'templates.pure-minimal',
            'Royal Burgundy' => 'templates.royal-burgundy',
        ];

        foreach ($views as $name => $viewPath) {
            $slug = \Illuminate\Support\Str::slug($name);
            $tpl = Template::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'view_path' => $viewPath, 'is_active' => true]
            );

            $inv = Invitation::create([
                'user_id' => $customer->id,
                'template_id' => $tpl->id,
                'title' => "Test {$name}",
                'slug' => "pub-{$slug}",
                'status' => 'published',
                'published_at' => now(),
            ]);
            $inv->couple()->create([
                'groom_name' => 'Raka',
                'bride_name' => 'Dina',
            ]);

            $this->get(route('public.invitation', $inv->slug))
                ->assertOk()
                ->assertSee('Raka')
                ->assertSee('Dina');
        }

        $this->actingAs($this->admin)
            ->get(route('admin.templates.index'))
            ->assertOk()
            ->assertSee('templates.emerald-garden')
            ->assertSee('templates.royal-burgundy');
    }
}
