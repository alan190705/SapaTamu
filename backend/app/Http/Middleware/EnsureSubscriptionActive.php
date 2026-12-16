<?php

namespace App\Http\Middleware;

use App\Services\SubscriptionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSubscriptionActive
{
    public function __construct(private SubscriptionService $subscriptions) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!$this->subscriptions->hasActiveSubscription($user)) {
            return redirect()
                ->route('customer.dashboard')
                ->with('warning', 'Anda perlu subscription aktif untuk mengakses fitur ini.');
        }

        return $next($request);
    }
}