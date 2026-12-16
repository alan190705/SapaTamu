<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InvitationSettingController extends Controller
{
    public function edit(Invitation $invitation): View
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $setting = $invitation->settings;

        return view('customer.invitations.settings.edit', compact('invitation', 'setting'));
    }

    public function update(Request $request, Invitation $invitation): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'primary_color' => ['nullable', 'string', 'max:20'],
            'secondary_color' => ['nullable', 'string', 'max:20'],
            'show_gallery' => ['boolean'],
            'show_gift' => ['boolean'],
            'show_rsvp' => ['boolean'],
            'show_wishes' => ['boolean'],
            'show_countdown' => ['boolean'],
        ]);

        $data['show_gallery'] = $request->boolean('show_gallery', true);
        $data['show_gift'] = $request->boolean('show_gift', true);
        $data['show_rsvp'] = $request->boolean('show_rsvp', true);
        $data['show_wishes'] = $request->boolean('show_wishes', true);
        $data['show_countdown'] = $request->boolean('show_countdown', true);

        $invitation->settings()->updateOrCreate(
            ['invitation_id' => $invitation->id],
            $data
        );

        return back()->with('success', 'Pengaturan tampilan berhasil disimpan.');
    }
}