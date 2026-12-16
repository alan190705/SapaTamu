<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalUsers' => User::where('role', User::ROLE_CUSTOMER)->count(),
            'totalInvitations' => Invitation::count(),
            'publishedInvitations' => Invitation::where('status', 'published')->count(),
            'activeSubscriptions' => Subscription::where('status', 'active')
                ->where('ends_at', '>', now())->count(),
            'pendingPayments' => Payment::where('status', 'pending')->count(),
            'revenue' => Payment::where('status', 'verified')->sum('amount'),
        ]);
    }
}