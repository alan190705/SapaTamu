@extends('layouts.dashboard')

@section('title', 'Metode Pembayaran')
@section('subtitle', 'Kelola rekening transfer manual dan payment gateway.')

@section('content')
<div class="mb-4 flex justify-end">
    <a href="{{ route('admin.payment-methods.create') }}" class="px-4 py-2 rounded-lg bg-neutral-900 text-white text-sm font-medium hover:bg-neutral-800">
        + Tambah Metode
    </a>
</div>

@if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 text-red-700 text-sm">{{ $errors->first() }}</div>
@endif

<div class="bg-white rounded-2xl border border-neutral-200 shadow-sm overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-neutral-50 text-neutral-500 text-xs uppercase">
            <tr>
                <th class="px-6 py-3">Nama</th>
                <th class="px-6 py-3">Kode</th>
                <th class="px-6 py-3">Tipe</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-100">
            @forelse($methods as $method)
                <tr class="hover:bg-neutral-50">
                    <td class="px-6 py-4 font-medium text-neutral-900">{{ $method->name }}</td>
                    <td class="px-6 py-4 text-neutral-500">{{ $method->code }}</td>
                    <td class="px-6 py-4">{{ ucfirst($method->type) }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs {{ $method->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-neutral-100 text-neutral-600' }}">
                            {{ $method->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.payment-methods.edit', $method) }}" class="text-sm text-neutral-900 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.payment-methods.destroy', $method) }}" class="inline" onsubmit="return confirm('Hapus metode ini?')">
                            @csrf @method('DELETE')
                            <button class="text-sm text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-neutral-500">Belum ada metode pembayaran.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
