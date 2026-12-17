<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\PaymentMethod;
use App\Models\Template;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function __construct(private PaymentService $payments) {}

    public function index(): View
    {
        $invitations = auth()->user()
            ->invitations()
            ->with(['template', 'payments'])
            ->latest()
            ->paginate(10);

        $price = $this->payments->getInvitationPrice();

        return view('customer.invitations.index', [
            'invitations' => $invitations,
            'price' => $price,
        ]);
    }

    public function create(): View
    {
        $templates = Template::where('is_active', true)->orderBy('name')->get();
        $price = $this->payments->getInvitationPrice();

        return view('customer.invitations.create', compact('templates', 'price'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', 'unique:invitations,slug'],
            'template_id' => ['nullable', 'exists:templates,id'],
        ]);

        $slug = $data['slug'] ?: Str::slug($data['title']);
        if (Invitation::withTrashed()->where('slug', $slug)->exists() && ! $request->filled('slug')) {
            $slug .= '-'.time();
        }

        $user = auth()->user();

        $invitation = $user->invitations()->create([
            'title' => $data['title'],
            'slug' => $slug,
            'template_id' => $data['template_id'] ?? null,
            'status' => 'draft',
        ]);

        $price = $this->payments->getInvitationPrice();

        if ($price === 0) {
            $method = PaymentMethod::where('type', 'manual')->where('is_active', true)->first();
            if ($method) {
                $this->payments->createCheckout($user, $method, $invitation);
            }

            return redirect()->route('customer.invitations.index')
                ->with('success', 'Undangan berhasil dibuat sebagai draft dan siap dipublikasikan.');
        }

        return redirect()->route('customer.checkout.index', ['invitation' => $invitation->id])
            ->with('success', 'Undangan berhasil disimpan sebagai draft. Silakan selesaikan pembayaran untuk undangan ini.');
    }

    public function edit(Invitation $invitation): View
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $templates = Template::where('is_active', true)->orderBy('name')->get();

        return view('customer.invitations.edit', compact('invitation', 'templates'));
    }

    public function update(Request $request, Invitation $invitation): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:invitations,slug,'.$invitation->id],
            'template_id' => ['nullable', 'exists:templates,id'],
        ]);

        $invitation->update($data);

        return redirect()->route('customer.invitations.index')
            ->with('success', 'Undangan berhasil diperbarui.');
    }

    public function destroy(Invitation $invitation): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $invitation->delete();

        return redirect()->route('customer.invitations.index')
            ->with('success', 'Undangan berhasil dihapus.');
    }

    public function publish(Invitation $invitation): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $price = $this->payments->getInvitationPrice();

        if ($price > 0 && ! $this->payments->isInvitationPaid($invitation)) {
            if ($pending = $this->payments->getPendingPaymentForInvitation($invitation)) {
                return redirect()->route('customer.checkout.show', $pending)
                    ->with('warning', 'Pembayaran untuk undangan ini masih menunggu verifikasi admin.');
            }

            return redirect()->route('customer.checkout.index', ['invitation' => $invitation->id])
                ->with('warning', 'Silakan selesaikan pembayaran untuk undangan ini sebelum mempublikasikan.');
        }

        $invitation->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return back()->with('success', 'Undangan berhasil dipublikasikan.');
    }

    public function preview(Invitation $invitation): View
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $invitation->load([
            'couple', 'events', 'galleries', 'music', 'stories', 'giftAccounts', 'settings',
            'wishes' => fn ($q) => $q->where('is_visible', true)->latest(),
            'rsvps',
        ]);

        return view('public.invitation', [
            'invitation' => $invitation,
            'guest' => null,
            'guestName' => null,
            'isPreview' => true,
        ]);
    }
}
