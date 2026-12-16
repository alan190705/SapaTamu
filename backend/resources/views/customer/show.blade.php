@extends('layouts.dashboard')

@section('title', 'Detail Customer')
@section('subtitle', 'Informasi lengkap customer dan langganannya.')

@section('content')
<div class="space-y-6">
    {{-- Tombol Kembali --}}
    <div>
        <a href="{{ route('admin.customers.index') }}" class="text-sm text-neutral-600 hover:text-neutral-900">&larr; Kembali ke daftar customer</a>
    </div>

    {{-- Kartu Profil --}}
    <div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-neutral-900">{{ $customer->name }}</h2>
        <p class="text-sm text-neutral-500">{{ $customer->email }}</p>

        <div class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
            <div>
                <p class="text-neutral-500">Status Akun</p>
                <p class="font-medium {{ $customer->is_active ? 'text-emerald-600' : 'text-red-600' }}">
                    {{ $customer->is_active ? 'Aktif' : 'Nonaktif' }}
                </p>
            </div>
            <div>
                <p class="text-neutral-500">Terdaftar</p>
                <p class="font-medium">{{ $customer->created_at->format('d M Y') }}</p>
            </div>
            <div>
                <p class="text-neutral-500">Login Terakhir</p>
                <p class="font-medium">{{ $customer->last_login_at ? $customer->last_login_at->diffForHumans() : '-' }}</p>
            </div>
            <div>
                <p class="text-neutral-500">Total Undangan</p>
                <p class="font-medium">{{ $customer->invitations->count() }}</p>
            </div>
        </div>
    </div>

    {{-- Riwayat Subscription --}}
    <div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm">
        <h3 class="text-base font-semibold text-neutral-900 mb-4">Riwayat Subscription</h3>
        @if($customer->subscriptions->isEmpty())
            <p class="text-sm text-neutral-500">Belum ada riwayat subscription.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-neutral-50 text-neutral-500 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-2">Paket</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2">Mulai</th>
                            <th class="px-4 py-2">Berakhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100">
                        @foreach($customer->subscriptions as $sub)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $sub->package->name ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="text-xs px-2 py-1 rounded-full {{ $sub->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-neutral-100 text-neutral-600' }}">
                                        {{ ucfirst($sub->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-neutral-500">{{ $sub->starts_at?->format('d M Y') ?? '-' }}</td>
                                <td class="px-4 py-3 text-neutral-500">{{ $sub->ends_at?->format('d M Y') ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection