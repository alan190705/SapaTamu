<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::where('role', User::ROLE_CUSTOMER)->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $customers = $query->paginate(10)->withQueryString();

        return view('admin.customers.index', [
            'customers' => $customers,
            'search' => $request->input('search'),
        ]);
    }

    public function show(User $customer): View
    {
        // Pastikan yang diakses benar-benar customer, bukan admin
        abort_if($customer->role !== User::ROLE_CUSTOMER, 404);

        $customer->load(['subscriptions.package', 'invitations']);

        return view('admin.customers.show', [
            'customer' => $customer,
        ]);
    }

    public function toggleActive(User $customer): RedirectResponse
    {
        abort_if($customer->role !== User::ROLE_CUSTOMER, 404);

        $customer->update([
            'is_active' => !$customer->is_active,
        ]);

        $status = $customer->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Customer {$customer->name} berhasil {$status}.");
    }
}