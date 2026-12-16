@extends('layouts.dashboard')

@section('title', 'Manajemen Customer')
@section('subtitle', 'Daftar seluruh pengguna customer platform.')

@section('content')
<div class="bg-white rounded-2xl border border-neutral-200 shadow-sm overflow-hidden">
    {{-- Bar Pencarian --}}
    <div class="p-4 border-b border-neutral-200">
        <form method="GET" action="{{ route('admin.customers.index') }}" class="flex gap-2 max-w-md">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau email..."
                class="flex-1 px-3 py-2 rounded-lg border border-neutral-300 text-sm focus:outline-none focus:ring-2 focus:ring-neutral-900/20">
            <button type="submit" class="px-4 py-2 rounded-lg bg-neutral-900 text-white text-sm font-medium hover:bg-neutral-800">
                Cari
            </button>
        </form>
    </div>

    {{-- Tabel --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-neutral-50 text-neutral-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3">Terdaftar</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-100">
                @forelse($customers as $customer)
                    <tr class="hover:bg-neutral-50">
                        <td class="px-6 py-4 font-medium text-neutral-900">{{ $customer->name }}</td>
                        <td class="px-6 py-4 text-neutral-600">{{ $customer->email }}</td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $customer->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $customer->is_active ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                                {{ $customer->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-neutral-500">{{ $customer->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('admin.customers.show', $customer) }}" class="text-sm text-neutral-900 hover:underline">Detail</a>
                            <form method="POST" action="{{ route('admin.customers.toggle', $customer) }}" class="inline-block">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-sm {{ $customer->is_active ? 'text-red-600 hover:underline' : 'text-emerald-600 hover:underline' }}">
                                    {{ $customer->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-neutral-500">Tidak ada customer ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($customers->hasPages())
        <div class="p-4 border-t border-neutral-200">
            {{ $customers->links() }}
        </div>
    @endif
</div>
@endsection