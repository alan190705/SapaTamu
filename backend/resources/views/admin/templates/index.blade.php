@extends('layouts.dashboard')

@section('title', 'Manajemen Template')
@section('subtitle', 'Kelola template undangan digital.')

@section('content')
<div class="mb-4 flex justify-end">
    <a href="{{ route('admin.templates.create') }}" class="px-4 py-2 rounded-lg bg-neutral-900 text-white text-sm font-medium">+ Tambah Template</a>
</div>

@if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 text-red-700 text-sm">{{ $errors->first() }}</div>
@endif

<div class="bg-white rounded-2xl border border-neutral-200 shadow-sm overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-neutral-50 text-neutral-500 text-xs uppercase">
            <tr>
                <th class="px-6 py-3">Nama</th>
                <th class="px-6 py-3">Kategori</th>
                <th class="px-6 py-3">Premium</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-100">
            @forelse($templates as $tpl)
                <tr class="hover:bg-neutral-50">
                    <td class="px-6 py-4">
                        <p class="font-medium">{{ $tpl->name }}</p>
                        <p class="text-xs text-neutral-500">{{ $tpl->slug }}</p>
                    </td>
                    <td class="px-6 py-4">{{ $tpl->category->name ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $tpl->is_premium ? 'Ya' : 'Tidak' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs {{ $tpl->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-neutral-100 text-neutral-600' }}">
                            {{ $tpl->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.templates.edit', $tpl) }}" class="text-sm text-neutral-900 hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.templates.destroy', $tpl) }}" class="inline" onsubmit="return confirm('Hapus template?')">
                            @csrf @method('DELETE')
                            <button class="text-sm text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-neutral-500">Belum ada template.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($templates->hasPages())
        <div class="p-4 border-t border-neutral-200">{{ $templates->links() }}</div>
    @endif
</div>
@endsection
