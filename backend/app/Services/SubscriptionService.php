<?php

namespace App\Services;

use App\Models\Package;
use App\Models\Subscription;
use App\Models\User;
use Carbon\Carbon;

class SubscriptionService
{
    public function hasActiveSubscription(User $user): bool
    {
        return $this->getActiveSubscription($user) !== null;
    }

    public function getActiveSubscription(User $user): ?Subscription
    {
        return $user->subscriptions()
            ->where('status', 'active')
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>', now())
            ->latest('ends_at')
            ->first();
    }

    public function canPublishInvitation(User $user): bool
    {
        $sub = $this->getActiveSubscription($user);

        if (!$sub || !$sub->package || !$sub->package->is_active) {
            return false;
        }

        $publishedCount = $user->invitations()
            ->where('status', 'published')
            ->count();

        return $publishedCount < $sub->package->max_invitations;
    }

    public function activateForPackage(User $user, Package $package, string $source = 'manual'): Subscription
    {
        $existing = $this->getActiveSubscription($user);
        $startsAt = $existing ? $existing->ends_at : now();
        $endsAt = Carbon::parse($startsAt)->addDays((int) $package->duration_days);

        if ($existing) {
            $existing->update(['ends_at' => $endsAt, 'status' => 'active']);
            return $existing;
        }

        return Subscription::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'status' => 'active',
            'starts_at' => now(),
            'ends_at' => $endsAt,
            'source' => $source,
        ]);
    }
}