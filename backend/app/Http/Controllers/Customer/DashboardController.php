<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\SubscriptionService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private SubscriptionService $subscriptions) {}

    public function index(): View
    {
        $user = auth()->user();

        return view('customer.dashboard', [
            'subscription' => $this->subscriptions->getActiveSubscription($user),
            'invitations' => $user->invitations()->latest()->take(5)->get(),
            'invitationCount' => $user->invitations()->count(),
            'draftCount' => $user->invitations()->where('status', 'draft')->count(),
            'publishedCount' => $user->invitations()->where('status', 'published')->count(),
            'canPublish' => $this->subscriptions->canPublishInvitation($user),
        ]);
    }
}