<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class GuestController extends Controller
{
    public function index(Invitation $invitation): View
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $guests = $invitation->guests()->latest()->paginate(15);

        return view('customer.invitations.guests.index', compact('invitation', 'guests'));
    }

    public function store(Request $request, Invitation $invitation): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'max_people' => ['nullable', 'integer', 'min:1', 'max:10'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $data['token'] = Str::random(32);
        $data['max_people'] = $data['max_people'] ?? 1;

        $invitation->guests()->create($data);

        return back()->with('success', 'Tamu berhasil ditambahkan.');
    }

    public function update(Request $request, Invitation $invitation, Guest $guest): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);
        abort_if($guest->invitation_id !== $invitation->id, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'max_people' => ['nullable', 'integer', 'min:1', 'max:10'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $guest->update($data);

        return back()->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function destroy(Invitation $invitation, Guest $guest): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);
        abort_if($guest->invitation_id !== $invitation->id, 404);

        $guest->delete();

        return back()->with('success', 'Tamu berhasil dihapus.');
    }
}