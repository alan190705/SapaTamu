<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\GuestVisit;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicInvitationController extends Controller
{
    public function show(Request $request, string $slug): View
    {
        $invitation = Invitation::with([
            'couple', 'events', 'galleries', 'music', 'stories', 'giftAccounts', 'settings',
            'wishes' => fn ($q) => $q->where('is_visible', true)->latest(),
            'rsvps',
        ])->where('slug', $slug)->firstOrFail();

        abort_if($invitation->status !== 'published', 404);

        // Cari tamu berdasarkan token (?to=TOKEN)
        $guest = null;
        if ($request->filled('to')) {
            $guest = Guest::where('invitation_id', $invitation->id)
                ->where('token', $request->input('to'))
                ->first();
        }

        // Catat kunjungan
        GuestVisit::create([
            'invitation_id' => $invitation->id,
            'guest_id' => $guest?->id,
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'visited_at' => now(),
        ]);

        // Increment view_count
        $invitation->increment('view_count');

        return view('public.invitation', [
            'invitation' => $invitation,
            'guest' => $guest,
            'guestName' => $guest?->name,
            'isPreview' => false,
        ]);
    }

        public function storeRsvp(Request $request, string $slug): \Illuminate\Http\RedirectResponse
    {
        $invitation = Invitation::where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'attendance' => ['required', 'in:yes,no,maybe'],
            'guest_count' => ['nullable', 'integer', 'min:1', 'max:10'],
            'message' => ['nullable', 'string', 'max:500'],
        ]);

        $guest = null;
        if ($request->filled('to')) {
            $guest = Guest::where('invitation_id', $invitation->id)
                ->where('token', $request->input('to'))
                ->first();
        }

        $invitation->rsvps()->create([
            'guest_id' => $guest?->id,
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'attendance' => $data['attendance'],
            'guest_count' => $data['guest_count'] ?? 1,
            'message' => $data['message'] ?? null,
        ]);

        return redirect()->to(route('public.invitation', $invitation->slug).'#rsvp')
            ->with('success', 'Terima kasih, konfirmasi kehadiran Anda sudah kami terima.');
    }

    public function storeWish(Request $request, string $slug): \Illuminate\Http\RedirectResponse
    {
        $invitation = Invitation::where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $guest = null;
        if ($request->filled('to')) {
            $guest = Guest::where('invitation_id', $invitation->id)
                ->where('token', $request->input('to'))
                ->first();
        }

        $invitation->wishes()->create([
            'guest_id' => $guest?->id,
            'name' => $data['name'],
            'message' => $data['message'],
            'is_visible' => true,
        ]);

        return redirect()->to(route('public.invitation', $invitation->slug).'#wishes')
            ->with('success', 'Ucapan & doa Anda berhasil dikirim.');
    }
}