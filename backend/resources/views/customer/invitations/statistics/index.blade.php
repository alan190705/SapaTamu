@extends('layouts.dashboard')

@section('title', 'Statistik Kunjungan')
@section('subtitle', 'Pantau kunjungan undangan Anda.')

@section('content')
<div class="mb-4">
    <a href="{{ route('customer.invitations.index') }}" class="text-sm text-neutral-600 hover:text-neutral-900">&larr; Kembali ke daftar undangan</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <x-stat-card label="Total Dilihat" :value="$viewCount" />
    <x-stat-card label="Total Kunjungan" :value="$totalVisits" />
    <x-stat-card label="Pengunjung Unik" :value="$uniqueVisitors" />
</div>

<div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm mb-6">
    <h3 class="text-sm font-semibold mb-4">Kunjungan 7 Hari Terakhir</h3>
    @if($last7Days->isEmpty())
        <p class="text-sm text-neutral-500">Belum ada data kunjungan.</p>
    @else
        <ul class="space-y-2 text-sm">
            @foreach($last7Days as $day)
                <li class="flex justify-between">
                    <span class="text-neutral-500">{{ \Carbon\Carbon::parse($day->date)->format('d M Y') }}</span>
                    <span class="font-medium">{{ $day->total }} kunjungan</span>
                </li>
            @endforeach
        </ul>
    @endif
</div>

<div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm">
    <h3 class="text-sm font-semibold mb-4">Tamu Paling Aktif Berkunjung</h3>
    @if($topGuests->isEmpty())
        <p class="text-sm text-neutral-500">Belum ada tamu yang tercatat berkunjung lewat link personal.</p>
    @else
        <ul class="space-y-2 text-sm">
            @foreach($topGuests as $row)
                <li class="flex justify-between">
                    <span>{{ $row->guest->name ?? 'Tamu' }}</span>
                    <span class="font-medium">{{ $row->total }}x</span>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection