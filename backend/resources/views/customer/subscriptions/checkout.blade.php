@extends('layouts.dashboard')

@section('title', 'Checkout Paket')
@section('subtitle', 'Selesaikan pembayaran untuk mengaktifkan paket.')

@section('content')
<div class="max-w-2xl space-y-6">
    <div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm">
        <h2 class="text-sm font-semibold text-neutral-700 mb-3">Detail Paket</h2>
        <p class="text-xl font-semibold">{{ $package->name }}</p>
        <p class="text-sm text-neutral-500">{{ $package->description }}</p>
        <p class="mt-2 text-2xl font-semibold">Rp {{ number_format($package->price, 0, ',', '.') }}</p>
        <p class="text-xs text-neutral-500">{{ $package->duration_days }} hari · maks {{ $package->max_invitations }} undangan</p>
    </div>

    <form method="POST" action="{{ route('customer.subscriptions.store-checkout', $package) }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1.5">Metode Pembayaran</label>
            <select name="payment_method_id" required class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
                @foreach($methods as $m)
                    <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->type }})</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1.5">Bukti Transfer (opsional, bisa diunggah nanti)</label>
            <input type="file" name="proof" accept="image/*" class="w-full text-sm">
        </div>

        <button class="px-5 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium">Buat Pembayaran</button>
    </form>
</div>
@endsection