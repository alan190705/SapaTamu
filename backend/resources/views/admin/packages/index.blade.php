@extends('layouts.dashboard')

@section('title', 'Manajemen Paket')
@section('subtitle', 'Kelola paket berlangganan SapaTamu.')

@section('content')
<div class="mb-4 flex justify-end">
    <a href="{{ route('admin.packages.create') }}" class="px-4 py-2 rounded-lg bg-neutral-900 text-white text-sm font-medium hover:bg-neutral-800">
        + Tambah Paket
    </a>
</div>

@if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 text-red-700 text-sm">{{ $errors->first() }}</div>
@endif

<div class="bg-white rounded-2xl border border-neutral-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-neutral-50 text-neutral-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3">Paket</th>
                    <th class="px-6 py-3">Harga</th>
                    <th class="px-6 py-3">Durasi</th>
                    <th class="px-6 py-3">Maks Undangan</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-100">
                @forelse($packages as $package)
                    <tr class="hover:bg-neutral-50">
                        <td class="px-6 py-4">
                            <p class="font-medium text-neutral-900">{{ $package->name }}</p>
                            <p class="text-xs text-neutral-500">{{ $package->slug }}</p>
                        </td>
                        <td class="px-6 py-4">Rp {{ number_format($package->price, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">{{ $package->duration_days }} hari</td>
                        <td class="px-6 py-4">{{ $package->max_invitations }} undangan</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs {{ $package->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-neutral-100 text-neutral-600' }}">
                                {{ $package->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('admin.packages.edit', $package) }}" class="text-sm text-neutral-900 hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.packages.destroy', $package) }}" class="inline-block" onsubmit="return confirm('Hapus paket ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-neutral-500">Belum ada paket.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($packages->hasPages())
        <div class="p-4 border-t border-neutral-200">{{ $packages->links() }}</div>
    @endif
</div>
@endsection

