@extends('layouts.dashboard')

@section('title', 'Manajemen Pembayaran')
@section('subtitle', 'Verifikasi pembayaran manual dan pantau status transaksi.')

@section('content')
@if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 text-red-700 text-sm">{{ $errors->first() }}</div>
@endif

{{-- Filter Status --}}
<div class="mb-4 flex flex-wrap gap-2">
    <a href="{{ route('admin.payments.index') }}"
       class="px-3 py-1.5 rounded-full text-xs font-medium {{ !$status ? 'bg-neutral-900 text-white' : 'bg-white border border-neutral-200 text-neutral-600 hover:bg-neutral-50' }}">
        Semua
    </a>
    <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}"
       class="px-3 py-1.5 rounded-full text-xs font-medium {{ $status === 'pending' ? 'bg-neutral-900 text-white' : 'bg-white border border-neutral-200 text-neutral-600 hover:bg-neutral-50' }}">
        Pending
    </a>
    <a href="{{ route('admin.payments.index', ['status' => 'verified']) }}"
       class="px-3 py-1.5 rounded-full text-xs font-medium {{ $status === 'verified' ? 'bg-neutral-900 text-white' : 'bg-white border border-neutral-200 text-neutral-600 hover:bg-neutral-50' }}">
        Verified
    </a>
    <a href="{{ route('admin.payments.index', ['status' => 'rejected']) }}"
       class="px-3 py-1.5 rounded-full text-xs font-medium {{ $status === 'rejected' ? 'bg-neutral-900 text-white' : 'bg-white border border-neutral-200 text-neutral-600 hover:bg-neutral-50' }}">
        Rejected
    </a>
</div>

<div class="bg-white rounded-2xl border border-neutral-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-neutral-50 text-neutral-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3">Customer</th>
                    <th class="px-6 py-3">Undangan / Paket</th>
                    <th class="px-6 py-3">Metode</th>
                    <th class="px-6 py-3">Jumlah</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-100">
                @forelse($payments as $payment)
                    <tr class="hover:bg-neutral-50">
                        <td class="px-6 py-4">
                            <p class="font-medium text-neutral-900">{{ $payment->user->name ?? '-' }}</p>
                            <p class="text-xs text-neutral-500">{{ $payment->user->email ?? '-' }}</p>
                        </td>
                        <td class="px-6 py-4">{{ $payment->invitation->title ?? $payment->package->name ?? '-' }}</td>
                        <td class="px-6 py-4">{{ $payment->method->name ?? '-' }}</td>
                        <td class="px-6 py-4 font-medium">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            @php
                                $badge = match($payment->status) {
                                    'verified' => 'bg-emerald-50 text-emerald-700',
                                    'rejected' => 'bg-red-50 text-red-700',
                                    default => 'bg-amber-50 text-amber-700',
                                };
                            @endphp
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $badge }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.payments.show', $payment) }}" class="text-sm text-neutral-900 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-neutral-500">Belum ada pembayaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages())
        <div class="p-4 border-t border-neutral-200">{{ $payments->links() }}</div>
    @endif
</div>
@endsection
