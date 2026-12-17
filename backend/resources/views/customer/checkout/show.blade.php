@extends('layouts.dashboard')

@section('title', 'Detail Pembayaran')
@section('subtitle', 'Instruksi transfer manual dan unggah bukti pembayaran.')

@section('content')
@php
    $cfg = $payment->method?->config ?? [];
    $badge = match($payment->status) {
        'verified' => ['Terverifikasi', 'bg-emerald-50 text-emerald-700'],
        'rejected' => ['Ditolak', 'bg-red-50 text-red-700'],
        default => ['Menunggu Verifikasi', 'bg-amber-50 text-amber-700'],
    };
    $isPdf = $payment->proof_path && str_ends_with(strtolower($payment->proof_path), '.pdf');
@endphp

<div class="space-y-6 max-w-3xl">
    <div class="flex items-center justify-between gap-4">
        <a href="{{ route('customer.invitations.index') }}" class="text-sm text-neutral-600 hover:text-neutral-900">
            &larr; Kembali ke daftar undangan
        </a>
        <a href="{{ route('customer.checkout.index') }}" class="text-sm text-neutral-600 hover:text-neutral-900">
            Riwayat pembayaran
        </a>
    </div>

    @if($errors->any())
        <div role="alert" class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Ringkasan Tagihan --}}
    <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm space-y-5">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-neutral-100 pb-4">
            <div>
                <p class="text-xs uppercase tracking-wide text-neutral-500">Referensi Pembayaran</p>
                <p class="mt-1 font-mono text-base font-semibold text-neutral-900">{{ $payment->reference }}</p>
                @if($payment->invitation)
                    <p class="mt-1 text-sm text-neutral-700">
                        Undangan: <strong>{{ $payment->invitation->title }}</strong>
                        <span class="text-xs text-neutral-500">(/{{ $payment->invitation->slug }})</span>
                    </p>
                @endif
                <span class="mt-2 inline-block rounded-full px-3 py-1 text-xs font-medium {{ $badge[1] }}">
                    {{ $badge[0] }}
                </span>
            </div>
            <div class="text-left sm:text-right">
                <p class="text-xs uppercase tracking-wide text-neutral-500">Total Transfer</p>
                <p class="mt-1 text-2xl font-bold text-[#2b3a33]">
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </p>
            </div>
        </div>

        {{-- Instruksi Rekening --}}
        <div class="rounded-xl bg-neutral-50 border border-neutral-200 p-4 space-y-2 text-sm">
            <p class="font-semibold text-neutral-900">Instruksi Transfer Manual ({{ $payment->method->name ?? '-' }})</p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                <div>
                    <p class="text-xs text-neutral-500">Bank</p>
                    <p class="font-medium text-neutral-900">{{ $cfg['bank_name'] ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-neutral-500">Nomor Rekening</p>
                    <p class="font-mono font-semibold text-neutral-900">{{ $cfg['account_number'] ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-neutral-500">Atas Nama</p>
                    <p class="font-medium text-neutral-900">{{ $cfg['account_holder'] ?? '-' }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-xs text-neutral-500">Dibuat pada</p>
                <p class="font-medium">{{ $payment->created_at->format('d M Y H:i') }}</p>
            </div>
            <div>
                <p class="text-xs text-neutral-500">Bukti diunggah pada</p>
                <p class="font-medium">{{ $payment->paid_at ? $payment->paid_at->format('d M Y H:i') : '-' }}</p>
            </div>
        </div>

        @if($payment->status === 'rejected')
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <p class="font-semibold">Pembayaran Ditolak</p>
                <p class="mt-1">{{ $payment->notes ?: 'Silakan buat transaksi baru dan unggah bukti transfer yang valid.' }}</p>
                <a href="{{ route('customer.checkout.index', $payment->invitation_id ? ['invitation' => $payment->invitation_id] : []) }}"
                   class="mt-3 inline-block font-medium underline">
                    Buat Pembayaran Baru
                </a>
            </div>
        @endif

        @if($payment->status === 'verified')
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="text-sm text-emerald-900">
                    <p class="font-semibold">Pembayaran Terverifikasi</p>
                    <p class="text-xs text-emerald-700 mt-0.5">Undangan Anda sekarang siap dilengkapi dan dipublikasikan.</p>
                </div>
                <a href="{{ route('customer.invitations.index') }}"
                   class="inline-flex items-center justify-center rounded-full bg-[#2b3a33] px-5 py-2 text-sm font-medium text-white hover:opacity-90 shrink-0">
                    Kelola Undangan
                </a>
            </div>
        @endif

        {{-- Preview Bukti Saat Ini --}}
        @if($payment->proof_path)
            <div class="pt-4 border-t border-neutral-100">
                <p class="text-sm font-medium text-neutral-700 mb-2">Bukti Pembayaran Terunggah</p>
                @if($isPdf)
                    <a href="{{ asset('storage/'.$payment->proof_path) }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 rounded-lg border border-neutral-300 px-3.5 py-2 text-sm text-neutral-800 hover:bg-neutral-50">
                        Lihat Dokumen PDF &rarr;
                    </a>
                @else
                    <a href="{{ asset('storage/'.$payment->proof_path) }}" target="_blank" rel="noopener">
                        <img src="{{ asset('storage/'.$payment->proof_path) }}" alt="Bukti pembayaran {{ $payment->reference }}"
                             class="max-h-72 rounded-xl border border-neutral-200">
                    </a>
                @endif
            </div>
        @endif
    </div>

    {{-- Form Upload Bukti --}}
    @if($payment->status === 'pending')
        <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-sm">
            <h3 class="text-base font-semibold text-neutral-900 mb-1">
                {{ $payment->proof_path ? 'Perbarui Bukti Transfer' : 'Unggah Bukti Transfer' }}
            </h3>
            <p class="text-xs text-neutral-500 mb-4">Unggah foto atau tangkapan layar bukti transfer Anda agar admin dapat segera memverifikasi.</p>

            <form method="POST" action="{{ route('customer.checkout.proof', $payment) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <input type="file" name="proof" required accept=".jpg,.jpeg,.png,.webp,.pdf"
                           class="block w-full text-sm text-neutral-700 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-medium file:bg-neutral-100 file:text-neutral-800 hover:file:bg-neutral-200">
                    <p class="mt-1 text-xs text-neutral-500">Format: JPG, PNG, WEBP, atau PDF (maks. 4 MB).</p>
                </div>

                <button type="submit"
                        class="inline-flex items-center justify-center rounded-full bg-[#2b3a33] px-6 py-2.5 text-sm font-medium text-white hover:opacity-90 transition">
                    Unggah Bukti Pembayaran
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
