@extends('layouts.dashboard')

@section('title', 'Laporan Transaksi')
@section('subtitle', 'Ringkasan dan riwayat transaksi pembayaran.')

@section('content')
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-neutral-200 p-5">
        <p class="text-xs uppercase text-neutral-500">Total Pendapatan</p>
        <p class="mt-1 text-xl font-semibold text-emerald-600">Rp {{ number_format($summary['total_verified'], 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-neutral-200 p-5">
        <p class="text-xs uppercase text-neutral-500">Transaksi Verified</p>
        <p class="mt-1 text-xl font-semibold">{{ $summary['count_verified'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-neutral-200 p-5">
        <p class="text-xs uppercase text-neutral-500">Pending</p>
        <p class="mt-1 text-xl font-semibold text-amber-600">{{ $summary['count_pending'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-neutral-200 p-5">
        <p class="text-xs uppercase text-neutral-500">Rejected</p>
        <p class="mt-1 text-xl font-semibold text-red-600">{{ $summary['count_rejected'] }}</p>
    </div>
</div>

<form method="GET" action="{{ route('admin.reports.transactions') }}" class="bg-white rounded-2xl border border-neutral-200 p-4 shadow-sm mb-6 flex flex-wrap items-end gap-3">
    <div>
        <label class="block text-xs font-medium mb-1">Status</label>
        <select name="status" class="px-3 py-2 rounded-lg border border-neutral-300 text-sm">
            <option value="">Semua</option>
            <option value="pending" {{ ($filters['status'] ?? '') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="verified" {{ ($filters['status'] ?? '') === 'verified' ? 'selected' : '' }}>Verified</option>
            <option value="rejected" {{ ($filters['status'] ?? '') === 'rejected' ? 'selected' : '' }}>Rejected</option>
        </select>
    </div>
    <div>
        <label class="block text-xs font-medium mb-1">Dari</label>
        <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="px-3 py-2 rounded-lg border border-neutral-300 text-sm">
    </div>
    <div>
        <label class="block text-xs font-medium mb-1">Sampai</label>
        <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="px-3 py-2 rounded-lg border border-neutral-300 text-sm">
    </div>
    <button class="px-4 py-2 rounded-lg bg-neutral-900 text-white text-sm font-medium">Filter</button>
    <a href="{{ route('admin.reports.transactions.export', request()->only(['status','from','to'])) }}"
       class="px-4 py-2 rounded-lg border border-neutral-300 text-sm">Export CSV</a>
</form>

<div class="bg-white rounded-2xl border border-neutral-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-neutral-50 text-neutral-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3">Reference</th>
                    <th class="px-6 py-3">Customer</th>
                    <th class="px-6 py-3">Paket</th>
                    <th class="px-6 py-3">Metode</th>
                    <th class="px-6 py-3">Jumlah</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Dibuat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-100">
                @forelse($payments as $p)
                    <tr>
                        <td class="px-6 py-3 font-mono text-xs">{{ $p->reference }}</td>
                        <td class="px-6 py-3">
                            <p class="font-medium">{{ $p->user->name ?? '-' }}</p>
                            <p class="text-xs text-neutral-500">{{ $p->user->email ?? '-' }}</p>
                        </td>
                        <td class="px-6 py-3">{{ $p->package->name ?? '-' }}</td>
                        <td class="px-6 py-3">{{ $p->method->name ?? '-' }}</td>
                        <td class="px-6 py-3">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-3">
                            <span class="text-xs px-2 py-1 rounded-full
                                @if($p->status === 'verified') bg-emerald-50 text-emerald-700
                                @elseif($p->status === 'rejected') bg-red-50 text-red-700
                                @else bg-amber-50 text-amber-700 @endif">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-3 text-xs text-neutral-500">{{ $p->created_at->format('d M Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-12 text-center text-neutral-500">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($payments->hasPages())
        <div class="p-4 border-t border-neutral-200">{{ $payments->links() }}</div>
    @endif
</div>
@endsection