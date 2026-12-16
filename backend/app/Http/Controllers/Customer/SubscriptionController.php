<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Services\ActivityLogService;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function __construct(
        private SubscriptionService $subscriptions,
        private ActivityLogService $activityLog
    ) {}

    public function index(): View
    {
        $user = auth()->user();

        return view('customer.subscriptions.index', [
            'packages' => Package::where('is_active', true)->orderBy('sort_order')->orderBy('price')->get(),
            'activeSubscription' => $this->subscriptions->getActiveSubscription($user),
            'subscriptions' => $user->subscriptions()->with('package')->latest()->get(),
            'payments' => $user->payments()->with(['package', 'method'])->latest()->get(),
        ]);
    }

    public function checkout(Package $package): View
    {
        abort_if(!$package->is_active, 404);

        $methods = PaymentMethod::where('is_active', true)->get();

        return view('customer.subscriptions.checkout', [
            'package' => $package,
            'methods' => $methods,
        ]);
    }

    public function storeCheckout(Request $request, Package $package): RedirectResponse
    {
        abort_if(!$package->is_active, 404);

        $data = $request->validate([
            'payment_method_id' => ['required', 'exists:payment_methods,id'],
            'proof' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $method = PaymentMethod::findOrFail($data['payment_method_id']);

        // Hanya dukung manual dulu untuk sekarang
        if ($method->type !== 'manual') {
            return back()->withErrors(['error' => 'Metode gateway akan tersedia setelah integrasi Midtrans.']);
        }

        // Cegah duplikat pending untuk paket yang sama
        $existingPending = Payment::where('user_id', auth()->id())
            ->where('package_id', $package->id)
            ->where('status', 'pending')
            ->latest()
            ->first();

        if ($existingPending) {
            return redirect()->route('customer.subscriptions.show-payment', $existingPending)
                ->with('warning', 'Anda sudah memiliki pembayaran pending untuk paket ini. Silakan selesaikan atau unggah bukti.');
        }

        $proofPath = null;
        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('payment-proofs', 'public');
        }

        $payment = Payment::create([
            'user_id' => auth()->id(),
            'package_id' => $package->id,
            'payment_method_id' => $method->id,
            'amount' => $package->price,
            'status' => 'pending',
            'reference' => 'PAY-'.strtoupper(Str::random(10)),
            'proof_path' => $proofPath,
            'paid_at' => $proofPath ? now() : null,
        ]);

        $this->activityLog->log('payment.created', $payment, [
            'package' => $package->name,
            'amount' => $package->price,
        ]);

        // Paket gratis (Rp 0) langsung aktif otomatis
        if ((int) $package->price === 0) {
            $payment->update([
                'status' => 'verified',
                'verified_at' => now(),
                'verified_by' => auth()->id(),
            ]);

            $subscription = $this->subscriptions->activateForPackage(
                auth()->user(),
                $package,
                'free'
            );

            $payment->update(['subscription_id' => $subscription->id]);

            return redirect()->route('customer.subscriptions.index')
                ->with('success', 'Paket gratis berhasil diaktifkan.');
        }

        return redirect()->route('customer.subscriptions.show-payment', $payment)
            ->with('success', 'Pembayaran dibuat. Silakan unggah bukti transfer jika belum.');
    }

    public function showPayment(Payment $payment): View
    {
        abort_if($payment->user_id !== auth()->id(), 403);

        $payment->load(['package', 'method']);

        return view('customer.subscriptions.payment', compact('payment'));
    }

    public function uploadProof(Request $request, Payment $payment): RedirectResponse
    {
        abort_if($payment->user_id !== auth()->id(), 403);

        if ($payment->status !== 'pending') {
            return back()->withErrors(['error' => 'Pembayaran ini sudah diproses.']);
        }

        $request->validate([
            'proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($payment->proof_path) {
            Storage::disk('public')->delete($payment->proof_path);
        }

        $path = $request->file('proof')->store('payment-proofs', 'public');

        $payment->update([
            'proof_path' => $path,
            'paid_at' => now(),
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }
}