<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Rsvp;
use App\Models\Wish;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InvitationInteractionController extends Controller
{
    public function rsvps(Invitation $invitation): View
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $rsvps = $invitation->rsvps()->latest()->paginate(20);
        $summary = [
            'total' => $invitation->rsvps()->count(),
            'yes' => $invitation->rsvps()->where('attendance', 'yes')->count(),
            'no' => $invitation->rsvps()->where('attendance', 'no')->count(),
            'maybe' => $invitation->rsvps()->where('attendance', 'maybe')->count(),
            'guests' => $invitation->rsvps()->where('attendance', 'yes')->sum('guest_count'),
        ];

        return view('customer.invitations.rsvps.index', compact('invitation', 'rsvps', 'summary'));
    }

    public function destroyRsvp(Invitation $invitation, Rsvp $rsvp): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);
        abort_if($rsvp->invitation_id !== $invitation->id, 404);

        $rsvp->delete();

        return back()->with('success', 'Data RSVP berhasil dihapus.');
    }

    public function wishes(Invitation $invitation): View
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $wishes = $invitation->wishes()->latest()->paginate(20);

        return view('customer.invitations.wishes.index', compact('invitation', 'wishes'));
    }

    public function toggleWish(Invitation $invitation, Wish $wish): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);
        abort_if($wish->invitation_id !== $invitation->id, 404);

        $wish->update(['is_visible' => !$wish->is_visible]);

        return back()->with('success', 'Status tampil ucapan diperbarui.');
    }

    public function destroyWish(Invitation $invitation, Wish $wish): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);
        abort_if($wish->invitation_id !== $invitation->id, 404);

        $wish->delete();

        return back()->with('success', 'Ucapan berhasil dihapus.');
    }

    public function statistics(Invitation $invitation): View
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $totalVisits = $invitation->visits()->count();
        $uniqueVisitors = $invitation->visits()->distinct('ip')->count('ip');

        $last7Days = $invitation->visits()
            ->where('visited_at', '>=', now()->subDays(7))
            ->selectRaw('DATE(visited_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topGuests = $invitation->visits()
            ->with('guest')
            ->whereNotNull('guest_id')
            ->selectRaw('guest_id, COUNT(*) as total')
            ->groupBy('guest_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return view('customer.invitations.statistics.index', [
            'invitation' => $invitation,
            'viewCount' => $invitation->view_count,
            'totalVisits' => $totalVisits,
            'uniqueVisitors' => $uniqueVisitors,
            'last7Days' => $last7Days,
            'topGuests' => $topGuests,
        ]);
    }
}