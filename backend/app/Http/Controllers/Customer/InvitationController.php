<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Template;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function __construct(private SubscriptionService $subscriptions) {}

    public function index(): View
    {
        $invitations = auth()->user()
            ->invitations()
            ->with('template')
            ->latest()
            ->paginate(10);

        return view('customer.invitations.index', [
            'invitations' => $invitations,
            'canPublish' => $this->subscriptions->canPublishInvitation(auth()->user()),
            'hasActiveSubscription' => $this->subscriptions->hasActiveSubscription(auth()->user()),
        ]);
    }

    public function create(): View
    {
        $templates = Template::where('is_active', true)->orderBy('name')->get();
        return view('customer.invitations.create', compact('templates'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'alpha_dash', 'unique:invitations,slug'],
            'template_id' => ['nullable', 'exists:templates,id'],
        ]);

        $slug = $data['slug'] ?: Str::slug($data['title']);
        if (Invitation::withTrashed()->where('slug', $slug)->exists() && !$request->filled('slug')) {
            $slug .= '-'.time();
        }

        auth()->user()->invitations()->create([
            'title' => $data['title'],
            'slug' => $slug,
            'template_id' => $data['template_id'] ?? null,
            'status' => 'draft',
        ]);

        return redirect()->route('customer.invitations.index')
            ->with('success', 'Undangan berhasil dibuat sebagai draft.');
    }

    public function edit(Invitation $invitation): View
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $templates = Template::where('is_active', true)->orderBy('name')->get();
        return view('customer.invitations.edit', compact('invitation', 'templates'));
    }

    public function update(Request $request, Invitation $invitation): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:invitations,slug,'.$invitation->id],
            'template_id' => ['nullable', 'exists:templates,id'],
        ]);

        $invitation->update($data);

        return redirect()->route('customer.invitations.index')
            ->with('success', 'Undangan berhasil diperbarui.');
    }

    public function destroy(Invitation $invitation): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $invitation->delete();

        return redirect()->route('customer.invitations.index')
            ->with('success', 'Undangan berhasil dihapus.');
    }

    public function publish(Invitation $invitation): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $user = auth()->user();

        if (!$this->subscriptions->canPublishInvitation($user)) {
            return back()->with('warning', 'Anda belum bisa mempublikasikan undangan. Pastikan subscription aktif dan belum mencapai batas paket.');
        }

        $invitation->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return back()->with('success', 'Undangan berhasil dipublikasikan.');
    }

        public function preview(Invitation $invitation): \Illuminate\View\View
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $invitation->load([
            'couple', 'events', 'galleries', 'music', 'stories', 'giftAccounts', 'settings',
            'wishes' => fn ($q) => $q->where('is_visible', true)->latest(),
            'rsvps',
        ]);

        return view('public.invitation', [
            'invitation' => $invitation,
            'guest' => null,
            'guestName' => null,
            'isPreview' => true,
        ]);
    }
}