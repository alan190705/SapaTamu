<?php

namespace App\Services;

use App\Models\Invitation;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PaymentService
{
    public function __construct(private ActivityLogService $activityLog) {}

    /**
     * Get flat per-invitation checkout price from site settings.
     */
    public function getInvitationPrice(): int
    {
        return max(0, (int) SiteSetting::get('invitation_price', 99000));
    }

    /**
     * Get the latest pending payment for a specific invitation, if any.
     */
    public function getPendingPaymentForInvitation(Invitation $invitation): ?Payment
    {
        return $invitation->payments()
            ->where('status', 'pending')
            ->latest()
            ->first();
    }

    /**
     * Determine whether a specific invitation already has a verified payment.
     */
    public function isInvitationPaid(Invitation $invitation): bool
    {
        return $invitation->payments()
            ->where('status', 'verified')
            ->exists();
    }

    /**
     * Get user's invitations that do not yet have a verified payment.
     */
    public function getUnpaidInvitations(User $user): Collection
    {
        return $user->invitations()
            ->whereDoesntHave('payments', fn ($q) => $q->where('status', 'verified'))
            ->with('latestPayment')
            ->latest()
            ->get();
    }

    /**
     * Create a flat-price checkout payment record for a single invitation.
     */
    public function createCheckout(
        User $user,
        PaymentMethod $method,
        Invitation $invitation,
        ?UploadedFile $proof = null
    ): Payment {
        return DB::transaction(function () use ($user, $method, $invitation, $proof) {
            $amount = $this->getInvitationPrice();
            $isFree = $amount === 0;
            $proofPath = $proof ? $proof->store('payment-proofs', 'public') : null;

            $payment = Payment::create([
                'user_id' => $user->id,
                'invitation_id' => $invitation->id,
                'package_id' => null,
                'payment_method_id' => $method->id,
                'amount' => $amount,
                'status' => $isFree ? 'verified' : 'pending',
                'reference' => $this->generateReference(),
                'proof_path' => $proofPath,
                'paid_at' => ($proofPath || $isFree) ? now() : null,
                'verified_at' => $isFree ? now() : null,
            ]);

            $this->activityLog->log('payment.created', $payment, [
                'invitation_id' => $invitation->id,
                'amount' => $payment->amount,
                'method' => $method->code,
                'status' => $payment->status,
            ], $user->id);

            return $payment;
        });
    }

    /**
     * Store or replace the payment proof image/document on public storage.
     */
    public function uploadProof(Payment $payment, UploadedFile $proof): Payment
    {
        $newPath = $proof->store('payment-proofs', 'public');

        if ($payment->proof_path && Storage::disk('public')->exists($payment->proof_path)) {
            Storage::disk('public')->delete($payment->proof_path);
        }

        $payment->update([
            'proof_path' => $newPath,
            'paid_at' => now(),
        ]);

        $this->activityLog->log('payment.proof_uploaded', $payment, [
            'invitation_id' => $payment->invitation_id,
            'proof_path' => $newPath,
        ], $payment->user_id);

        return $payment;
    }

    /**
     * Generate a unique PAY-XXXX reference code.
     */
    private function generateReference(): string
    {
        do {
            $reference = 'PAY-'.strtoupper(Str::random(8));
        } while (Payment::where('reference', $reference)->exists());

        return $reference;
    }
}
