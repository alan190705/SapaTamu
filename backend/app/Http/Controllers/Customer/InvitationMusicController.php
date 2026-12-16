<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class InvitationMusicController extends Controller
{
    public function edit(Invitation $invitation): View
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $music = $invitation->music;

        return view('customer.invitations.music.edit', compact('invitation', 'music'));
    }

    public function update(Request $request, Invitation $invitation): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:500'],
            'audio' => ['nullable', 'file', 'mimes:mp3,wav,ogg', 'max:5120'],
            'is_active' => ['boolean'],
        ]);

        $music = $invitation->music;

        if ($request->hasFile('audio')) {
            if ($music && $music->file_path && Storage::disk('public')->exists($music->file_path)) {
                Storage::disk('public')->delete($music->file_path);
            }
            $data['file_path'] = $request->file('audio')->store('invitation-music', 'public');
        }

        unset($data['audio']);
        $data['is_active'] = $request->boolean('is_active', true);

        $invitation->music()->updateOrCreate(
            ['invitation_id' => $invitation->id],
            $data
        );

        return back()->with('success', 'Musik undangan berhasil disimpan.');
    }

    public function destroyAudio(Invitation $invitation): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $music = $invitation->music;
        if ($music) {
            if ($music->file_path && Storage::disk('public')->exists($music->file_path)) {
                Storage::disk('public')->delete($music->file_path);
            }
            $music->update(['file_path' => null]);
        }

        return back()->with('success', 'File audio dihapus.');
    }
}