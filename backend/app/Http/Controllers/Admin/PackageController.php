<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\SiteSetting;
use App\Services\ActivityLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function __construct(private ActivityLogService $activityLog) {}

    public function index(): View
    {
        $invitationPrice = max(0, (int) SiteSetting::get('invitation_price', 99000));

        $summary = [
            'verified_count' => Payment::where('status', 'verified')->count(),
            'pending_count' => Payment::where('status', 'pending')->count(),
            'total_revenue' => Payment::where('status', 'verified')->sum('amount'),
        ];

        return view('admin.packages.index', compact('invitationPrice', 'summary'));
    }

    public function updatePrice(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'invitation_price' => ['required', 'integer', 'min:0'],
        ]);

        $oldPrice = (int) SiteSetting::get('invitation_price', 99000);
        $newPrice = (int) $data['invitation_price'];

        SiteSetting::set('invitation_price', (string) $newPrice);

        $this->activityLog->log('pricing.updated', null, [
            'old_price' => $oldPrice,
            'new_price' => $newPrice,
        ]);

        return back()->with('success', 'Harga undangan berhasil diperbarui.');
    }
}
