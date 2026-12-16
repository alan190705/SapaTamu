<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PaymentMethodController extends Controller
{
    public function index(): View
    {
        $methods = PaymentMethod::latest()->paginate(10);
        return view('admin.payment_methods.index', compact('methods'));
    }

    public function create(): View
    {
        return view('admin.payment_methods.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:100', 'unique:payment_methods,code'],
            'type' => ['required', 'in:manual,gateway'],
            'is_active' => ['boolean'],
            'config' => ['nullable', 'array'],
        ]);

        PaymentMethod::create([
            'name' => $data['name'],
            'code' => $data['code'],
            'type' => $data['type'],
            'is_active' => $request->boolean('is_active'),
            'config' => $data['config'] ?? [],
        ]);

        return redirect()->route('admin.payment-methods.index')
            ->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    public function edit(PaymentMethod $paymentMethod): View
    {
        return view('admin.payment_methods.edit', compact('paymentMethod'));
    }

    public function update(Request $request, PaymentMethod $paymentMethod): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:100', 'unique:payment_methods,code,'.$paymentMethod->id],
            'type' => ['required', 'in:manual,gateway'],
            'is_active' => ['boolean'],
            'config' => ['nullable', 'array'],
        ]);

        $paymentMethod->update([
            'name' => $data['name'],
            'code' => $data['code'],
            'type' => $data['type'],
            'is_active' => $request->boolean('is_active'),
            'config' => $data['config'] ?? [],
        ]);

        return redirect()->route('admin.payment-methods.index')
            ->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    public function destroy(PaymentMethod $paymentMethod): RedirectResponse
    {
        if ($paymentMethod->payments()->exists()) {
            return back()->withErrors(['error' => 'Metode tidak bisa dihapus karena sudah digunakan pada pembayaran.']);
        }

        $paymentMethod->delete();

        return redirect()->route('admin.payment-methods.index')
            ->with('success', 'Metode pembayaran berhasil dihapus.');
    }
}