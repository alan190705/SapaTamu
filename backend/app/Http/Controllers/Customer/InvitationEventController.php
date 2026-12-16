<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\InvitationEvent;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InvitationEventController extends Controller
{
    public function index(Invitation $invitation): View
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $events = $invitation->events()->orderBy('event_at')->get();

        return view('customer.invitations.events.index', compact('invitation', 'events'));
    }

    public function store(Request $request, Invitation $invitation): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'event_at' => ['required', 'date'],
            'location_name' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'maps_url' => ['nullable', 'url', 'max:500'],
        ]);

        $invitation->events()->create($data);

        return back()->with('success', 'Acara berhasil ditambahkan.');
    }

    public function update(Request $request, Invitation $invitation, InvitationEvent $event): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);
        abort_if($event->invitation_id !== $invitation->id, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'event_at' => ['required', 'date'],
            'location_name' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'maps_url' => ['nullable', 'url', 'max:500'],
        ]);

        $event->update($data);

        return back()->with('success', 'Acara berhasil diperbarui.');
    }

    public function destroy(Invitation $invitation, InvitationEvent $event): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);
        abort_if($event->invitation_id !== $invitation->id, 404);

        $event->delete();

        return back()->with('success', 'Acara berhasil dihapus.');
    }
}