@extends('layouts.dashboard')

@section('title', 'Dashboard Super Admin')
@section('subtitle', 'Ringkasan aktivitas platform, undangan, dan transaksi.')

@section('content')
<div class="space-y-6">
    {{-- Banner Harga & Aksi Cepat --}}
    <div class="rounded-[26px] bg-[#1D242B] text-white p-6 sm:p-7 flex flex-col md:flex-row md:items-center md:justify-between gap-5 shadow-[0_24px_54px_-28px_rgba(29,36,43,0.4)]">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-[#E8CFA6]">Tarif Aktif Per Undangan</p>
            <h2 class="mt-1.5 font-serif text-3xl sm:text-4xl font-medium">
                {{ $invitationPrice === 0 ? 'Gratis' : 'Rp '.number_format($invitationPrice, 0, ',', '.') }}
            </h2>
            <p class="mt-1 text-xs text-white/70">Diterapkan otomatis saat customer membuat undangan baru.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('admin.packages.index') }}" class="rounded-full bg-[#E8CFA6] px-5 py-2.5 text-xs font-semibold text-[#1D242B] hover:opacity-95 transition">
                Ubah Harga Undangan
            </a>
            <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}" class="rounded-full border border-white/25 px-5 py-2.5 text-xs font-medium text-white hover:bg-white/10 transition">
                Pending ({{ $pendingPayments }})
            </a>
        </div>
    </div>

    {{-- Statistik Utama --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <x-stat-card label="Total Customer" :value="$totalUsers" hint="Akun customer terdaftar" />
        <x-stat-card label="Total Undangan" :value="$totalInvitations" hint="Draft &amp; dipublikasikan" />
        <x-stat-card label="Undangan Publik" :value="$publishedInvitations" hint="Aktif dapat diakses tamu" />
        <x-stat-card label="Pembayaran Verified" :value="$verifiedPayments" hint="Transaksi terkonfirmasi" />
        <x-stat-card label="Pembayaran Pending" :value="$pendingPayments" hint="Menunggu verifikasi admin" />
        <x-stat-card label="Total Pendapatan" :value="'Rp '.number_format($revenue, 0, ',', '.')" hint="Akumulasi transaksi verified" />
    </div>

    {{-- Bento Terbaru --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Pembayaran Terbaru --}}
        <div class="rounded-[24px] bg-white/95 border border-[#E6E0D4] p-6 shadow-[0_14px_34px_-24px_rgba(29,36,43,0.16)]">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-serif text-2xl font-medium text-[#1D242B]">Pembayaran Terbaru</h2>
                <a href="{{ route('admin.payments.index') }}" class="text-xs font-medium text-[#9B6B38] hover:underline">Lihat semua &rarr;</a>
            </div>

            <div class="divide-y divide-[#EFEAE0]">
                @forelse($recentPayments as $pay)
                    @php
                        $badge = match($pay->status) {
                            'verified' => 'bg-emerald-50 text-emerald-700',
                            'rejected' => 'bg-red-50 text-red-700',
                            default => 'bg-amber-50 text-amber-700',
                        };
                    @endphp
                    <div class="py-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-[#1D242B]">
                                {{ $pay->user->name ?? '-' }}
                                <span class="text-xs font-normal text-[#68645C]">&middot; {{ $pay->invitation->title ?? 'Undangan' }}</span>
                            </p>
                            <p class="text-xs text-[#68645C] font-mono">{{ $pay->reference }} &middot; Rp {{ number_format($pay->amount, 0, ',', '.') }}</p>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ $badge }}">{{ ucfirst($pay->status) }}</span>
                            <a href="{{ route('admin.payments.show', $pay) }}" class="text-xs font-medium text-[#1D242B] hover:underline">Detail</a>
                        </div>
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-[#68645C]">Belum ada pembayaran.</p>
                @endforelse
            </div>
        </div>

        {{-- Undangan Terbaru --}}
        <div class="rounded-[24px] bg-white/95 border border-[#E6E0D4] p-6 shadow-[0_14px_34px_-24px_rgba(29,36,43,0.16)]">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-serif text-2xl font-medium text-[#1D242B]">Undangan Terbaru</h2>
                <a href="{{ route('admin.customers.index') }}" class="text-xs font-medium text-[#9B6B38] hover:underline">Customers &rarr;</a>
            </div>

            <div class="divide-y divide-[#EFEAE0]">
                @forelse($recentInvitations as $inv)
                    <div class="py-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-[#1D242B]">{{ $inv->title }}</p>
                            <p class="truncate text-xs text-[#68645C]">{{ $inv->user->name ?? '-' }} &middot; {{ $inv->template->name ?? 'Default' }}</p>
                        </div>
                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-medium {{ $inv->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-[#F6F3EC] text-[#68645C]' }}">
                            {{ ucfirst($inv->status) }}
                        </span>
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-[#68645C]">Belum ada undangan.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
