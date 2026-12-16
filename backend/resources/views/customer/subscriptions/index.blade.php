@extends('layouts.dashboard')

@section('title', 'Paket & Subscription')
@section('subtitle', 'Pilih paket untuk mengaktifkan publikasi undangan.')

@section('content')
{{-- Paket Aktif --}}
<div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm mb-8">
    <h2 class="text-sm font-semibold text-neutral-700 mb-2">Paket Aktif</h2>
    @if($activeSubscription && $activeSubscription->package)
        <p class="text-xl font-semibold">{{ $activeSubscription->package->name }}</p>
        <p class="text-sm text-neutral-500">
            Aktif sampai {{ $activeSubscription->ends_at->format('d M Y') }} ({{ $activeSubscription->ends_at->diffForHumans() }})
        </p>
    @else
        <p class="text-sm text-neutral-500">Belum ada paket aktif.</p>
    @endif
</div>

{{-- Daftar Paket --}}
<h2 class="text-sm font-semibold text-neutral-700 mb-3">Pilih Paket</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @forelse($packages as $pkg)
        <div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm flex flex-col">
            <h3 class="text-lg font-semibold">{{ $pkg->name }}</h3>
            <p class="text-sm text-neutral-500 mt-1">{{ $pkg->description }}</p>
            <p class="mt-4 text-2xl font-semibold">
                @if($pkg->price == 0) Gratis
                @else Rp {{ number_format($pkg->price, 0, ',', '.') }}
                @endif
            </p>
            <p class="text-xs text-neutral-500">{{ $pkg->duration_days }} hari · maks {{ $pkg->max_invitations }} undangan</p>

            <ul class="mt-4 space-y-1 text-xs text-neutral-600 flex-1">
                @foreach($pkg->features as $f)
                    <li>✓ {{ $f->feature_label }}@if($f->value) ({{ $f->value }})@endif</li>
                @endforeach
            </ul>

            <a href="{{ route('customer.subscriptions.checkout', $pkg) }}"
               class="mt-5 block text-center px-4 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium hover:bg-neutral-800">
                Pilih Paket
            </a>
        </div>
    @empty
        <p class="text-sm text-neutral-500">Belum ada paket tersedia.</p>
    @endforelse
</div>

{{-- Riwayat Pembayaran --}}
<h2 class="text-sm font-semibold text-neutral-700 mb-3">Riwayat Pembayaran</h2>
<div class="bg-white rounded-2xl border border-neutral-200 shadow-sm overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-neutral-50 text-neutral-500 text-xs uppercase">
            <tr>
                <th class="px-6 py-3">Reference</th>
                <th class="px-6 py-3">Paket</th>
                <th class="px-6 py-3">Metode</th>
                <th class="px-6 py-3">Jumlah</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-100">
            @forelse($payments as $pay)
                <tr>
                    <td class="px-6 py-3 font-mono text-xs">{{ $pay->reference }}</td>
                    <td class="px-6 py-3">{{ $pay->package->name ?? '-' }}</td>
                    <td class="px-6 py-3">{{ $pay->method->name ?? '-' }}</td>
                    <td class="px-6 py-3">Rp {{ number_format($pay->amount, 0, ',', '.') }}</td>
                    <td class="px-6 py-3">
                        <span class="px-2 py-1 rounded-full text-xs
                            @if($pay->status === 'verified') bg-emerald-50 text-emerald-700
                            @elseif($pay->status === 'rejected') bg-red-50 text-red-700
                            @else bg-amber-50 text-amber-700 @endif">
                            {{ ucfirst($pay->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-3 text-right">
                        <a href="{{ route('customer.subscriptions.show-payment', $pay) }}" class="text-sm text-neutral-900 hover:underline">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-6 py-10 text-center text-neutral-500">Belum ada pembayaran.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection