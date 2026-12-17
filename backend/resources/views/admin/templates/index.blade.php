@extends('layouts.dashboard')

@section('title', 'Manajemen Template')
@section('subtitle', 'Kelola desain template undangan digital.')

@section('content')
<div class="mb-4 flex justify-end">
    <a href="{{ route('admin.templates.create') }}" class="px-5 py-2.5 rounded-full bg-[#1D242B] text-white text-xs font-medium hover:opacity-90 transition">+ Tambah Template</a>
</div>

@if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-2xl bg-red-50 text-red-700 text-sm">{{ $errors->first() }}</div>
@endif

<div class="bg-white/95 rounded-[24px] border border-[#E6E0D4] shadow-[0_14px_34px_-24px_rgba(29,36,43,0.16)] overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#F6F3EC] text-[#68645C] text-xs uppercase">
                <tr>
                    <th class="px-6 py-3.5">Preview &amp; Nama</th>
                    <th class="px-6 py-3.5">Kategori</th>
                    <th class="px-6 py-3.5">View Path</th>
                    <th class="px-6 py-3.5">Status</th>
                    <th class="px-6 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#EFEAE0]">
                @forelse($templates as $tpl)
                    <tr class="hover:bg-[#FAF8F4]">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3.5">
                                <div class="h-14 w-11 shrink-0 rounded-lg overflow-hidden border border-[#E6E0D4]">
                                    <x-template-preview-card :template="$tpl" :showCategory="false" />
                                </div>
                                <div>
                                    <p class="font-medium text-[#1D242B]">{{ $tpl->name }}</p>
                                    <p class="text-xs text-[#68645C]">{{ $tpl->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">{{ $tpl->category->name ?? '-' }}</td>
                        <td class="px-6 py-4 font-mono text-xs text-[#68645C]">{{ $tpl->view_path ?: 'templates.default' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $tpl->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-neutral-100 text-neutral-600' }}">
                                {{ $tpl->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('admin.templates.edit', $tpl) }}" class="text-xs font-medium text-[#1D242B] hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.templates.destroy', $tpl) }}" class="inline" onsubmit="return confirm('Hapus template?')">
                                @csrf @method('DELETE')
                                <button class="text-xs font-medium text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-12 text-center text-[#68645C]">Belum ada template.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($templates->hasPages())
        <div class="p-4 border-t border-[#EFEAE0]">{{ $templates->links() }}</div>
    @endif
</div>
@endsection
