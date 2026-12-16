<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\InvitationGallery;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class InvitationGalleryController extends Controller
{
    public function index(Invitation $invitation): View
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $galleries = $invitation->galleries()->orderBy('sort_order')->orderBy('id')->get();

        return view('customer.invitations.galleries.index', compact('invitation', 'galleries'));
    }

    public function store(Request $request, Invitation $invitation): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $request->validate([
            'photos' => ['required', 'array'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        $caption = $request->input('caption');

        foreach ($request->file('photos') as $photo) {
            $path = $photo->store('invitation-galleries', 'public');

            $invitation->galleries()->create([
                'file_path' => $path,
                'caption' => $caption,
                'sort_order' => 0,
            ]);
        }

        return back()->with('success', 'Foto berhasil diunggah ke galeri.');
    }

    public function destroy(Invitation $invitation, InvitationGallery $gallery): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);
        abort_if($gallery->invitation_id !== $invitation->id, 404);

        if ($gallery->file_path && Storage::disk('public')->exists($gallery->file_path)) {
            Storage::disk('public')->delete($gallery->file_path);
        }

        $gallery->delete();

        return back()->with('success', 'Foto berhasil dihapus dari galeri.');
    }
}