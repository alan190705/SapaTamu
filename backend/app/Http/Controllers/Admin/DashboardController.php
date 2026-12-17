<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Payment;
use App\Models\SiteSetting;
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
            'verifiedPayments' => Payment::where('status', 'verified')->count(),
            'pendingPayments' => Payment::where('status', 'pending')->count(),
            'revenue' => Payment::where('status', 'verified')->sum('amount'),
            'invitationPrice' => max(0, (int) SiteSetting::get('invitation_price', 99000)),
            'recentPayments' => Payment::with(['user', 'invitation', 'method'])->latest()->take(5)->get(),
            'recentInvitations' => Invitation::with(['user', 'template'])->latest()->take(5)->get(),
        ]);
    }
}
