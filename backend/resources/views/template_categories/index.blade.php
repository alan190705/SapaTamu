@extends('layouts.dashboard')

@section('title', 'Kategori Template')
@section('subtitle', 'Kelola kategori template undangan.')

@section('content')
@if(session('success'))
    <div class="mb-4 px-4 py-3 rounded-lg bg-emerald-50 text-emerald-700 text-sm">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 text-red-700 text-sm">{{ $errors->first() }}</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Form Tambah --}}
    <div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm h-fit">
        <h2 class="text-sm font-semibold mb-4">Tambah Kategori Baru</h2>
        <form method="POST" action="{{ route('admin.template-categories.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-medium mb-1">Nama</label>
                <input type="text" name="name" required class="w-full px-3 py-2 rounded-lg border border-neutral-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Slug (opsional)</label>
                <input type="text" name="slug" class="w-full px-3 py-2 rounded-lg border border-neutral-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium mb-1">Deskripsi</label>
                <textarea name="description" rows="2" class="w-full px-3 py-2 rounded-lg border border-neutral-300 text-sm"></textarea>
            </div>
            <button class="w-full py-2 rounded-lg bg-neutral-900 text-white text-sm font-medium">Simpan</button>
        </form>
    </div>

    {{-- Tabel --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-neutral-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-neutral-50 text-neutral-500 text-xs uppercase">
                <tr>
                    <th class="px-5 py-3">Nama</th>
                    <th class="px-5 py-3">Slug</th>
                    <th class="px-5 py-3">Jumlah Template</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-100">
                @forelse($categories as $cat)
                    <tr>
                        <td class="px-5 py-3 font-medium">{{ $cat->name }}</td>
                        <td class="px-5 py-3 text-neutral-500">{{ $cat->slug }}</td>
                        <td class="px-5 py-3">{{ $cat->templates_count }}</td>
                        <td class="px-5 py-3 text-right">
                            <form method="POST" action="{{ route('admin.template-categories.destroy', $cat) }}" class="inline" onsubmit="return confirm('Hapus kategori?')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-10 text-center text-neutral-500">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection