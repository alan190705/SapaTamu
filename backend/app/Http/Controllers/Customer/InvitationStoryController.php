<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\InvitationStory;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InvitationStoryController extends Controller
{
    public function index(Invitation $invitation): View
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $stories = $invitation->stories()->orderBy('sort_order')->orderBy('story_date')->get();

        return view('customer.invitations.stories.index', compact('invitation', 'stories'));
    }

    public function store(Request $request, Invitation $invitation): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'story_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $invitation->stories()->create($data);

        return back()->with('success', 'Cerita berhasil ditambahkan.');
    }

    public function update(Request $request, Invitation $invitation, InvitationStory $story): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);
        abort_if($story->invitation_id !== $invitation->id, 404);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'story_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $story->update($data);

        return back()->with('success', 'Cerita berhasil diperbarui.');
    }

    public function destroy(Invitation $invitation, InvitationStory $story): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);
        abort_if($story->invitation_id !== $invitation->id, 404);

        $story->delete();

        return back()->with('success', 'Cerita berhasil dihapus.');
    }
}