<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private ActivityLogService $activityLog) {}

    public function index(Request $request): View
    {
        $query = Payment::with(['user', 'invitation', 'package', 'method'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $payments = $query->paginate(10)->withQueryString();

        return view('admin.payments.index', [
            'payments' => $payments,
            'status' => $request->input('status'),
        ]);
    }

    public function show(Payment $payment): View
    {
        $payment->load(['user', 'invitation', 'package', 'method', 'verifier']);

        return view('admin.payments.show', compact('payment'));
    }

    public function verify(Payment $payment): RedirectResponse
    {
        if ($payment->status !== 'pending') {
            return back()->withErrors(['error' => 'Pembayaran ini sudah diproses.']);
        }

        DB::transaction(function () use ($payment) {
            $payment->update([
                'status' => 'verified',
                'verified_at' => now(),
                'verified_by' => auth()->id(),
            ]);

            $this->activityLog->log('payment.verified', $payment, [
                'amount' => $payment->amount,
            ]);
        });

        return redirect()->route('admin.payments.index')
            ->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function reject(Request $request, Payment $payment): RedirectResponse
    {
        if ($payment->status !== 'pending') {
            return back()->withErrors(['error' => 'Pembayaran ini sudah diproses.']);
        }

        $data = $request->validate([
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $payment->update([
            'status' => 'rejected',
            'verified_at' => now(),
            'verified_by' => auth()->id(),
            'notes' => $data['notes'] ?? null,
        ]);

        $this->activityLog->log('payment.rejected', $payment, [
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Pembayaran ditolak.');
    }
}
