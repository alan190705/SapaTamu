<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private PaymentService $payments) {}

    public function index(Request $request): View
    {
        $user = auth()->user();

        $price = $this->payments->getInvitationPrice();
        $methods = PaymentMethod::where('type', 'manual')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $unpaidInvitations = $this->payments->getUnpaidInvitations($user);

        $selectedInvitation = null;
        if ($request->filled('invitation')) {
            $selectedInvitation = $user->invitations()->find($request->integer('invitation'));
        }
        $selectedInvitation ??= $unpaidInvitations->first();

        $pendingPayment = $selectedInvitation
            ? $this->payments->getPendingPaymentForInvitation($selectedInvitation)
            : null;

        $latestPayments = $user->payments()
            ->with(['method', 'invitation'])
            ->latest()
            ->take(10)
            ->get();

        return view('customer.checkout.index', [
            'price' => $price,
            'methods' => $methods,
            'unpaidInvitations' => $unpaidInvitations,
            'selectedInvitation' => $selectedInvitation,
            'pendingPayment' => $pendingPayment,
            'latestPayments' => $latestPayments,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $data = $request->validate([
            'invitation_id' => ['required', 'integer', 'exists:invitations,id'],
            'payment_method_id' => [
                'required',
                Rule::exists('payment_methods', 'id')
                    ->where('type', 'manual')
                    ->where('is_active', true),
            ],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ]);

        $invitation = Invitation::findOrFail($data['invitation_id']);
        abort_if($invitation->user_id !== $user->id, 403);

        if ($this->payments->isInvitationPaid($invitation)) {
            return redirect()->route('customer.invitations.index')
                ->with('success', 'Pembayaran untuk undangan ini sudah terverifikasi.');
        }

        if ($pending = $this->payments->getPendingPaymentForInvitation($invitation)) {
            return redirect()->route('customer.checkout.show', $pending)
                ->with('warning', 'Undangan ini masih memiliki pembayaran yang menunggu verifikasi admin.');
        }

        $method = PaymentMethod::findOrFail($data['payment_method_id']);
        $payment = $this->payments->createCheckout($user, $method, $invitation, $request->file('proof'));

        if ($payment->status === 'verified') {
            return redirect()->route('customer.invitations.index')
                ->with('success', 'Pembayaran berhasil dikonfirmasi. Undangan siap dipublikasikan.');
        }

        $message = $payment->proof_path
            ? 'Pembayaran dan bukti transfer berhasil dikirim. Menunggu verifikasi admin.'
            : 'Tagihan berhasil dibuat. Silakan lakukan transfer dan unggah bukti pembayaran.';

        return redirect()->route('customer.checkout.show', $payment)
            ->with('success', $message);
    }

    public function show(Payment $payment): View
    {
        abort_if($payment->user_id !== auth()->id(), 403);

        $payment->load(['method', 'invitation']);

        return view('customer.checkout.show', compact('payment'));
    }

    public function uploadProof(Request $request, Payment $payment): RedirectResponse
    {
        abort_if($payment->user_id !== auth()->id(), 403);

        if ($payment->status !== 'pending') {
            return back()->withErrors([
                'proof' => 'Bukti pembayaran hanya dapat diunggah untuk transaksi berstatus pending.',
            ]);
        }

        $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:4096'],
        ]);

        $this->payments->uploadProof($payment, $request->file('proof'));

        return redirect()->route('customer.checkout.show', $payment)
            ->with('success', 'Bukti transfer berhasil diunggah. Menunggu verifikasi admin.');
    }
}
