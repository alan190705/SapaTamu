<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\GiftAccount;
use App\Models\Invitation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GiftAccountController extends Controller
{
    public function index(Invitation $invitation): View
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $accounts = $invitation->giftAccounts()->orderBy('sort_order')->orderBy('id')->get();

        return view('customer.invitations.gifts.index', compact('invitation', 'accounts'));
    }

    public function store(Request $request, Invitation $invitation): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'bank_name' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:100'],
            'account_holder' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $invitation->giftAccounts()->create($data);

        return back()->with('success', 'Rekening hadiah berhasil ditambahkan.');
    }

    public function update(Request $request, Invitation $invitation, GiftAccount $account): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);
        abort_if($account->invitation_id !== $invitation->id, 404);

        $data = $request->validate([
            'bank_name' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:100'],
            'account_holder' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $account->update($data);

        return back()->with('success', 'Rekening hadiah berhasil diperbarui.');
    }

    public function destroy(Invitation $invitation, GiftAccount $account): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);
        abort_if($account->invitation_id !== $invitation->id, 404);

        $account->delete();

        return back()->with('success', 'Rekening hadiah berhasil dihapus.');
    }
}