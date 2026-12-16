<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\InvitationDomain;
use App\Services\DomainService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InvitationDomainController extends Controller
{
    public function __construct(private DomainService $domains) {}

    public function index(Invitation $invitation): View
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $domainList = $invitation->domains()->latest()->get();

        return view('customer.invitations.domains.index', [
            'invitation' => $invitation,
            'domains' => $domainList,
            'pathUrl' => $this->domains->pathUrl($invitation),
            'subdomainUrl' => $this->domains->subdomainUrl($invitation),
            'mode' => config('app.invitation_url_mode', 'path'),
        ]);
    }

    public function store(Request $request, Invitation $invitation): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);

        $data = $request->validate([
            'domain' => ['required', 'string', 'max:255', 'unique:invitation_domains,domain'],
        ]);

        $domain = strtolower(trim($data['domain']));

        if (!$this->domains->isValidCustomDomain($domain)) {
            return back()->withErrors(['domain' => 'Format domain tidak valid.']);
        }

        $invitation->domains()->create([
            'domain' => $domain,
            'is_primary' => false,
            'is_verified' => false,
        ]);

        return back()->with('success', 'Domain berhasil ditambahkan. Hubungi admin untuk verifikasi.');
    }

    public function destroy(Invitation $invitation, InvitationDomain $domain): RedirectResponse
    {
        abort_if($invitation->user_id !== auth()->id(), 403);
        abort_if($domain->invitation_id !== $invitation->id, 404);

        $domain->delete();

        return back()->with('success', 'Domain berhasil dihapus.');
    }
}