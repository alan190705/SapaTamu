@extends('layouts.dashboard')

@section('title', 'Detail Pembayaran')
@section('subtitle', 'Verifikasi atau tolak pembayaran manual.')

@section('content')
<div class="space-y-6 max-w-3xl">
    <div>
        <a href="{{ route('admin.payments.index') }}" class="text-sm text-neutral-600 hover:text-neutral-900">&larr; Kembali ke daftar pembayaran</a>
    </div>

    @if($errors->any())
        <div class="px-4 py-3 rounded-lg bg-red-50 text-red-700 text-sm">{{ $errors->first() }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-neutral-500">Status</p>
                <p class="mt-1 text-lg font-semibold capitalize">{{ $payment->status }}</p>
            </div>
            <p class="text-2xl font-semibold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm pt-2 border-t border-neutral-100">
            <div>
                <p class="text-neutral-500">Customer</p>
                <p class="font-medium">{{ $payment->user->name ?? '-' }}</p>
                <p class="text-xs text-neutral-500">{{ $payment->user->email ?? '-' }}</p>
            </div>
            <div>
                <p class="text-neutral-500">Undangan / Item</p>
                <p class="font-medium">{{ $payment->invitation->title ?? $payment->package->name ?? 'Undangan Digital' }}</p>
                @if($payment->invitation)
                    <p class="text-xs text-neutral-500">/{{ $payment->invitation->slug }}</p>
                @elseif($payment->package)
                    <p class="text-xs text-neutral-500">{{ $payment->package->duration_days ?? '-' }} hari</p>
                @endif
            </div>
            <div>
                <p class="text-neutral-500">Metode Pembayaran</p>
                <p class="font-medium">{{ $payment->method->name ?? '-' }}</p>
            </div>
            <div>
                <p class="text-neutral-500">Reference</p>
                <p class="font-medium font-mono">{{ $payment->reference ?? '-' }}</p>
            </div>
            <div>
                <p class="text-neutral-500">Dibuat</p>
                <p class="font-medium">{{ $payment->created_at->format('d M Y H:i') }}</p>
            </div>
            <div>
                <p class="text-neutral-500">Diverifikasi</p>
                <p class="font-medium">{{ $payment->verified_at ? $payment->verified_at->format('d M Y H:i') : '-' }}</p>
            </div>
        </div>

        @if($payment->proof_path)
            @php
                $isPdf = str_ends_with(strtolower($payment->proof_path), '.pdf');
            @endphp
            <div class="pt-4 border-t border-neutral-100">
                <p class="text-sm text-neutral-500 mb-2">Bukti Pembayaran</p>
                <a href="{{ asset('storage/'.$payment->proof_path) }}" target="_blank" rel="noopener" class="text-sm text-blue-600 hover:underline">
                    Lihat bukti pembayaran
                </a>
                @unless($isPdf)
                    <div class="mt-3">
                        <img src="{{ asset('storage/'.$payment->proof_path) }}" alt="Bukti pembayaran" class="max-h-80 rounded-lg border border-neutral-200">
                    </div>
                @endunless
            </div>
        @endif

        @if($payment->notes)
            <div class="pt-4 border-t border-neutral-100">
                <p class="text-sm text-neutral-500">Catatan</p>
                <p class="text-sm">{{ $payment->notes }}</p>
            </div>
        @endif
    </div>

    @if($payment->status === 'pending')
        <div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-4">
            <h3 class="text-sm font-semibold">Tindakan</h3>

            <form method="POST" action="{{ route('admin.payments.verify', $payment) }}">
                @csrf
                @method('PATCH')
                <button type="submit"
                    style="background-color:#059669;color:#ffffff;padding:10px 20px;border-radius:8px;font-size:14px;font-weight:600;border:none;cursor:pointer;">
                    Verifikasi Pembayaran
                </button>
            </form>

            <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" class="space-y-2">
                @csrf
                @method('PATCH')
                <label class="block text-xs font-medium text-neutral-500">Atau tolak pembayaran:</label>
                <div class="flex flex-col md:flex-row gap-2">
                    <input type="text" name="notes" placeholder="Alasan penolakan (opsional)"
                        class="flex-1 px-3 py-2 rounded-lg border border-neutral-300 text-sm">
                    <button type="submit"
                        style="background-color:#dc2626;color:#ffffff;padding:10px 20px;border-radius:8px;font-size:14px;font-weight:600;border:none;cursor:pointer;">
                        Tolak Pembayaran
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>
@endsection
