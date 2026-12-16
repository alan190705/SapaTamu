@extends('layouts.dashboard')

@section('title', 'Dashboard Customer')
@section('subtitle', 'Ringkasan undangan dan paket Anda.')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <p class="text-sm text-neutral-500">Selamat datang, {{ auth()->user()->name }}.</p>
    </div>
    <a href="{{ route('customer.invitations.create') }}" class="px-4 py-2 rounded-lg bg-neutral-900 text-white text-sm font-medium hover:bg-neutral-800">
        + Buat Undangan
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <x-stat-card label="Total Undangan" :value="$invitationCount" />
    <x-stat-card label="Draft" :value="$draftCount" />
    <x-stat-card label="Dipublikasikan" :value="$publishedCount" />
</div>

{{-- Status Paket --}}
<div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm mb-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <p class="text-xs uppercase tracking-wide text-neutral-500">Paket Aktif</p>
            @if($subscription && $subscription->package)
                <p class="mt-1 text-xl font-semibold text-neutral-900">{{ $subscription->package->name }}</p>
                <p class="text-sm text-neutral-500">
                    Aktif sampai {{ $subscription->ends_at->format('d M Y') }} ({{ $subscription->ends_at->diffForHumans() }})
                </p>
                <p class="text-sm text-neutral-500 mt-1">
                    Maks. {{ $subscription->package->max_invitations }} undangan dipublikasikan.
                </p>
            @else
                <p class="mt-1 text-xl font-semibold text-neutral-900">Belum ada paket aktif</p>
                <p class="text-sm text-neutral-500">Pilih paket untuk mulai mempublikasikan undangan.</p>
            @endif
        </div>
        <div class="flex gap-2">
            @if($subscription)
                <a href="{{ route('customer.subscriptions.index') }}" class="px-4 py-2 rounded-lg border border-neutral-300 text-sm hover:bg-neutral-50">
                    Lihat Paket
                </a>
            @else
                <a href="{{ route('customer.subscriptions.index') }}" class="px-4 py-2 rounded-lg bg-neutral-900 text-white text-sm font-medium hover:bg-neutral-800">
                    Pilih Paket
                </a>
            @endif
        </div>
    </div>
</div>

{{-- Undangan Terbaru --}}
<div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-sm font-semibold text-neutral-700">Undangan Terbaru</h2>
        <a href="{{ route('customer.invitations.index') }}" class="text-xs text-neutral-500 hover:text-neutral-900">Lihat semua &rarr;</a>
    </div>

    @forelse($invitations as $inv)
        <div class="flex items-center justify-between py-3 border-b border-neutral-100 last:border-0">
            <div>
                <p class="text-sm font-medium">{{ $inv->title ?? 'Undangan #'.$inv->id }}</p>
                <p class="text-xs text-neutral-500">{{ $inv->slug }}</p>
            </div>
            <span class="text-xs px-2.5 py-1 rounded-full {{ $inv->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-neutral-100 text-neutral-600' }}">
                {{ ucfirst($inv->status) }}
            </span>
        </div>
    @empty
        <p class="text-sm text-neutral-500">Belum ada undangan. Klik "Buat Undangan" untuk mulai.</p>
    @endforelse
</div>
@endsection