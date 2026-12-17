<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private PaymentService $payments) {}

    public function index(): View
    {
        $user = auth()->user();

        $invitations = $user->invitations()->with('payments')->latest()->take(5)->get();
        $latestPayment = $user->payments()->with(['method', 'invitation'])->latest()->first();
        $unpaidInvitations = $this->payments->getUnpaidInvitations($user);
        $invitationPrice = $this->payments->getInvitationPrice();

        $totalRsvp = $user->invitations()->withCount('rsvps')->get()->sum('rsvps_count');
        $totalWishes = $user->invitations()->withCount('wishes')->get()->sum('wishes_count');
        $totalVisits = $user->invitations()->sum('view_count');

        return view('customer.dashboard', [
            'latestPayment' => $latestPayment,
            'firstUnpaidInvitation' => $unpaidInvitations->first(),
            'unpaidCount' => $unpaidInvitations->count(),
            'invitationPrice' => $invitationPrice,
            'invitations' => $invitations,
            'invitationCount' => $user->invitations()->count(),
            'draftCount' => $user->invitations()->where('status', 'draft')->count(),
            'publishedCount' => $user->invitations()->where('status', 'published')->count(),
            'totalRsvp' => $totalRsvp,
            'totalWishes' => $totalWishes,
            'totalVisits' => $totalVisits,
        ]);
    }
}
