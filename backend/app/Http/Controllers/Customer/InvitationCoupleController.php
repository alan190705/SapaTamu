<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InvitationCoupleController extends Controller
{
    public function edit(Invitation $invitation): View
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $couple = $invitation->couple;

        return view('customer.invitations.couple', compact('invitation', 'couple'));
    }

    public function update(Request $request, Invitation $invitation): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'groom_name' => ['required', 'string', 'max:255'],
            'groom_nickname' => ['nullable', 'string', 'max:255'],
            'groom_parents' => ['nullable', 'string', 'max:500'],
            'groom_bio' => ['nullable', 'string', 'max:1000'],
            'bride_name' => ['required', 'string', 'max:255'],
            'bride_nickname' => ['nullable', 'string', 'max:255'],
            'bride_parents' => ['nullable', 'string', 'max:500'],
            'bride_bio' => ['nullable', 'string', 'max:1000'],
        ]);

        $invitation->couple()->updateOrCreate(
            ['invitation_id' => $invitation->id],
            $data
        );

        return back()->with('success', 'Data mempelai berhasil disimpan.');
    }
}