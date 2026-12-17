@extends('layouts.dashboard')

@section('title', 'Dashboard Customer')
@section('subtitle', 'Ringkasan undangan dan status pembayaran Anda.')

@section('content')
@php
    $statusMap = [
        'published' => ['Dipublikasikan', 'bg-emerald-50 text-emerald-700', 'bg-emerald-500'],
        'draft'     => ['Draft', 'bg-[#F6F3EC] text-[#68645C]', 'bg-[#9B6B38]'],
    ];

    $paymentBadge = match($latestPayment?->status) {
        'verified' => ['Terverifikasi', 'bg-emerald-50 text-emerald-700', 'bg-emerald-500'],
        'pending'  => ['Menunggu Verifikasi', 'bg-amber-50 text-amber-700', 'bg-amber-500'],
        'rejected' => ['Ditolak', 'bg-red-50 text-red-700', 'bg-red-500'],
        default    => ['Belum Ada Pembayaran', 'bg-[#F6F3EC] text-[#68645C]', 'bg-[#9B6B38]'],
    };

    $pendingUnpaid = $firstUnpaidInvitation?->latestPayment?->status === 'pending'
        ? $firstUnpaidInvitation->latestPayment
        : null;
@endphp

<div class="space-y-6">
    {{-- Sapaan Editorial --}}
    <div class="rounded-[28px] bg-white/95 border border-[#E6E0D4] p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 shadow-[0_18px_45px_-28px_rgba(29,36,43,0.16)]">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-[#9B6B38]">Selamat Datang</p>
            <h2 class="mt-1 font-serif text-3xl sm:text-4xl font-medium text-[#1D242B] leading-tight">
                Halo, <span class="italic text-[#9B6B38]">{{ auth()->user()->name }}</span>.
            </h2>
            <p class="mt-1.5 text-sm text-[#68645C]">
                Buat undangan digital pilihan Anda, lengkapi data, lalu bagikan link personal ke tamu.
            </p>
        </div>
        <a href="{{ route('customer.invitations.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-full bg-[#1D242B] px-6 py-3 text-xs font-medium text-white hover:opacity-90 transition shrink-0">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M10 4v12M4 10h12"/></svg>
            Buat undangan
        </a>
    </div>

    {{-- Status Pembayaran Terakhir --}}
    <div class="rounded-[26px] bg-white/95 border border-[#E6E0D4] p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-5 shadow-[0_14px_34px_-24px_rgba(29,36,43,0.14)]">
        <div class="space-y-1.5">
            <div class="flex flex-wrap items-center gap-2.5">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-[#68645C]">Status Pembayaran Terakhir</p>
                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-0.5 text-xs font-medium {{ $paymentBadge[1] }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $paymentBadge[2] }}"></span>
                    {{ $paymentBadge[0] }}
                </span>
            </div>

            @if($pendingUnpaid)
                <h3 class="font-serif text-2xl font-medium text-[#1D242B]">
                    Menunggu konfirmasi admin ({{ $pendingUnpaid->reference }})
                </h3>
                <p class="text-sm text-[#68645C]">
                    Undangan <strong>{{ $firstUnpaidInvitation->title }}</strong> &middot;
                    Rp {{ number_format($pendingUnpaid->amount, 0, ',', '.') }}.
                    {{ $pendingUnpaid->proof_path ? 'Bukti pembayaran sudah diunggah.' : 'Silakan unggah bukti transfer.' }}
                </p>
            @elseif($firstUnpaidInvitation && $invitationPrice > 0)
                <h3 class="font-serif text-2xl font-medium text-[#1D242B]">
                    {{ $unpaidCount }} undangan belum dibayar
                </h3>
                <p class="text-sm text-[#68645C]">
                    Selesaikan pembayaran untuk <strong>{{ $firstUnpaidInvitation->title }}</strong> (Rp {{ number_format($invitationPrice, 0, ',', '.') }}) agar bisa dipublikasikan.
                </p>
            @elseif($latestPayment)
                <h3 class="font-serif text-2xl font-medium text-[#1D242B]">
                    Pembayaran terakhir terverifikasi ({{ $latestPayment->reference }})
                </h3>
                <p class="text-sm text-[#68645C]">
                    @if($latestPayment->invitation)
                        Undangan: <strong>{{ $latestPayment->invitation->title }}</strong> &middot;
                    @endif
                    Rp {{ number_format($latestPayment->amount, 0, ',', '.') }}
                </p>
            @else
                <h3 class="font-serif text-2xl font-medium text-[#1D242B]">
                    Buat undangan terlebih dahulu, lalu selesaikan pembayaran
                </h3>
                <p class="text-sm text-[#68645C]">
                    Biaya {{ $invitationPrice === 0 ? 'Gratis' : 'Rp '.number_format($invitationPrice, 0, ',', '.').' per undangan' }}.
                </p>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            @if($pendingUnpaid)
                <a href="{{ route('customer.checkout.show', $pendingUnpaid) }}" class="rounded-full bg-[#9B6B38] px-5 py-2.5 text-xs font-medium text-white hover:opacity-90 transition">
                    {{ $pendingUnpaid->proof_path ? 'Detail Pembayaran' : 'Unggah Bukti' }}
                </a>
            @elseif($firstUnpaidInvitation && $invitationPrice > 0)
                <a href="{{ route('customer.checkout.index', ['invitation' => $firstUnpaidInvitation->id]) }}" class="rounded-full bg-[#9B6B38] px-5 py-2.5 text-xs font-medium text-white hover:opacity-90 transition">
                    Bayar Sekarang
                </a>
            @else
                <a href="{{ route('customer.invitations.create') }}" class="rounded-full bg-[#1D242B] px-5 py-2.5 text-xs font-medium text-white hover:opacity-90 transition">
                    Buat Undangan
                </a>
            @endif
        </div>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        @foreach([
            ['Total Undangan', $invitationCount, 'Semua undangan yang Anda buat'],
            ['Draft', $draftCount, 'Menunggu dilengkapi / dibayar'],
            ['Dipublikasikan', $publishedCount, 'Sudah aktif dibuka tamu'],
        ] as [$label, $value, $hint])
            <x-stat-card :label="$label" :value="$value" :hint="$hint" />
        @endforeach
    </div>

    {{-- Undangan Terbaru --}}
    <div class="rounded-[26px] bg-white/95 border border-[#E6E0D4] p-6 shadow-[0_14px_34px_-24px_rgba(29,36,43,0.14)]">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="font-serif text-2xl font-medium text-[#1D242B]">Undangan terbaru</h2>
            <a href="{{ route('customer.invitations.index') }}" class="text-xs font-medium text-[#9B6B38] hover:underline">Lihat semua &rarr;</a>
        </div>

        @forelse($invitations as $inv)
            @php
                $title = $inv->title ?? 'Undangan #'.$inv->id;
                [$statusLabel, $statusClass, $statusDot] = $statusMap[$inv->status] ?? [ucfirst($inv->status), 'bg-[#F6F3EC] text-[#68645C]', 'bg-[#9B6B38]'];
            @endphp
            <div class="flex items-center gap-4 border-b border-[#EFEAE0] py-4 last:border-0">
                <span class="font-serif flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#F6F3EC] border border-[#E6E0D4] text-xl text-[#9B6B38]">
                    {{ mb_strtoupper(mb_substr($title, 0, 1)) }}
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-[#1D242B]">{{ $title }}</p>
                    <p class="truncate text-xs text-[#68645C]">/{{ $inv->slug }}</p>
                </div>
                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium {{ $statusClass }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $statusDot }}"></span>{{ $statusLabel }}
                </span>
            </div>
        @empty
            <div class="py-12 text-center">
                <p class="font-serif text-3xl text-[#1D242B]">Belum ada undangan</p>
                <p class="mt-1 text-sm text-[#68645C]">Mulai dengan membuat undangan pertama Anda.</p>
                <a href="{{ route('customer.invitations.create') }}" class="mt-5 inline-flex items-center justify-center rounded-full bg-[#1D242B] px-6 py-2.5 text-xs font-medium text-white hover:opacity-90 transition">
                    Buat undangan
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection
