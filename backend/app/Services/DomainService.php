<?php

namespace App\Services;

use App\Models\Invitation;
use App\Models\InvitationDomain;

class DomainService
{
    /**
     * URL path: /i/{slug}
     */
    public function pathUrl(Invitation $invitation): string
    {
        return route('public.invitation', $invitation->slug);
    }

    /**
     * URL subdomain: {slug}.{baseDomain}
     * Hanya jika INVITATION_URL_MODE=subdomain
     */
    public function subdomainUrl(Invitation $invitation): ?string
    {
        $base = config('app.invitation_base_domain', 'localhost');
        $slug = $invitation->slug;

        if (!$base || !$slug) {
            return null;
        }

        $scheme = request()->getScheme() ?: 'http';
        return "{$scheme}://{$slug}.{$base}";
    }

    /**
     * URL berdasarkan mode (path / subdomain)
     */
    public function invitationUrl(Invitation $invitation): string
    {
        if (config('app.invitation_url_mode') === 'subdomain') {
            return $this->subdomainUrl($invitation) ?? $this->pathUrl($invitation);
        }

        return $this->pathUrl($invitation);
    }

    /**
     * Cek apakah slug bisa dipakai subdomain
     */
    public function isSlugValidForSubdomain(string $slug): bool
    {
        return (bool) preg_match('/^[a-z0-9]([a-z0-9-]*[a-z0-9])?$/', $slug);
    }

    /**
     * Validasi domain manual custom
     */
    public function isValidCustomDomain(string $domain): bool
    {
        return (bool) preg_match('/^(?!-)[A-Za-z0-9-]{1,63}(?<!-)(\.[A-Za-z0-9-]{1,63})+$/', $domain);
    }
}