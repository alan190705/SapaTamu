@extends('layouts.dashboard')

@section('title', 'Edit Metode Pembayaran')
@section('subtitle', 'Perbarui detail metode pembayaran.')

@section('content')
<form method="POST" action="{{ route('admin.payment-methods.update', $paymentMethod) }}" class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-4 max-w-2xl">
    @csrf @method('PUT')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1.5">Nama Metode</label>
            <input type="text" name="name" value="{{ old('name', $paymentMethod->name) }}" required class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">Kode</label>
            <input type="text" name="code" value="{{ old('code', $paymentMethod->code) }}" required class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1.5">Tipe</label>
        <select name="type" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            <option value="manual" {{ $paymentMethod->type === 'manual' ? 'selected' : '' }}>Transfer Manual</option>
            <option value="gateway" {{ $paymentMethod->type === 'gateway' ? 'selected' : '' }}>Payment Gateway</option>
        </select>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1.5">Nama Bank</label>
            <input type="text" name="config[bank_name]" value="{{ old('config.bank_name', $paymentMethod->config['bank_name'] ?? '') }}" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">Nomor Rekening</label>
            <input type="text" name="config[account_number]" value="{{ old('config.account_number', $paymentMethod->config['account_number'] ?? '') }}" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1.5">Atas Nama</label>
        <input type="text" name="config[account_holder]" value="{{ old('config.account_holder', $paymentMethod->config['account_holder'] ?? '') }}" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
    </div>

    <label class="inline-flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" {{ $paymentMethod->is_active ? 'checked' : '' }}>
        <span>Aktif</span>
    </label>

    <div class="pt-4 flex gap-3">
        <button class="px-5 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium">Simpan Perubahan</button>
        <a href="{{ route('admin.payment-methods.index') }}" class="px-5 py-2.5 rounded-lg border border-neutral-300 text-sm">Batal</a>
    </div>
</form>
@endsection