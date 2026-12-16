@extends('layouts.dashboard')

@section('title', 'Detail Pembayaran')
@section('subtitle', 'Selesaikan pembayaran dan unggah bukti transfer.')

@section('content')
<div class="max-w-2xl space-y-6">
    @if($errors->any())
        <div class="px-4 py-3 rounded-lg bg-red-50 text-red-700 text-sm">{{ $errors->first() }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-3">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase text-neutral-500">Status</p>
                <p class="text-lg font-semibold capitalize">{{ $payment->status }}</p>
            </div>
            <p class="text-2xl font-semibold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
        </div>
        <div class="text-sm text-neutral-600 space-y-1 pt-2 border-t border-neutral-100">
            <p><span class="text-neutral-500">Paket:</span> {{ $payment->package->name ?? '-' }}</p>
            <p><span class="text-neutral-500">Reference:</span> {{ $payment->reference }}</p>
            <p><span class="text-neutral-500">Metode:</span> {{ $payment->method->name ?? '-' }}</p>
        </div>
    </div>

    @if($payment->method && $payment->method->type === 'manual')
        <div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm">
            <h3 class="text-sm font-semibold mb-2">Instruksi Transfer</h3>
            <p class="text-sm text-neutral-600">Transfer ke rekening berikut:</p>
            <div class="mt-3 p-4 rounded-lg bg-neutral-50 border border-neutral-200 text-sm space-y-1">
                <p><span class="text-neutral-500">Bank:</span> {{ $payment->method->config['bank_name'] ?? '-' }}</p>
                <p><span class="text-neutral-500">No. Rekening:</span> {{ $payment->method->config['account_number'] ?? '-' }}</p>
                <p><span class="text-neutral-500">Atas Nama:</span> {{ $payment->method->config['account_holder'] ?? '-' }}</p>
            </div>
        </div>
    @endif

    @if($payment->proof_path)
        <div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm">
            <h3 class="text-sm font-semibold mb-2">Bukti Pembayaran</h3>
            <img src="{{ asset('storage/'.$payment->proof_path) }}" alt="Bukti transfer" class="max-h-80 rounded-lg border border-neutral-200">
        </div>
    @endif

    @if($payment->status === 'pending')
        <form method="POST" action="{{ route('customer.subscriptions.upload-proof', $payment) }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-3">
            @csrf
            <h3 class="text-sm font-semibold">Unggah Bukti Transfer</h3>
            <input type="file" name="proof" accept="image/*" required class="w-full text-sm">
            <button class="px-5 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium">Unggah</button>
        </form>
    @endif
</div>
@endsection
