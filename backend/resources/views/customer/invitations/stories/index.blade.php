@extends('layouts.dashboard')

@section('title', 'Cerita Cinta')
@section('subtitle', 'Kelola kisah perjalanan cinta Anda.')

@section('content')
<div class="mb-4">
    <a href="{{ route('customer.invitations.index') }}" class="text-sm text-neutral-600 hover:text-neutral-900">&larr; Kembali ke daftar undangan</a>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 rounded-lg bg-emerald-50 text-emerald-700 text-sm">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 text-red-700 text-sm">{{ $errors->first() }}</div>
@endif

{{-- Form Tambah --}}
<div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm mb-6">
    <h2 class="text-sm font-semibold text-neutral-900 mb-4">Tambah Cerita Baru</h2>
    <form method="POST" action="{{ route('customer.invitations.stories.store', $invitation) }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1.5">Judul</label>
                <input type="text" name="title" required placeholder="Pertama Bertemu"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1.5">Tanggal</label>
                <input type="date" name="story_date" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">Deskripsi</label>
            <textarea name="description" rows="2" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm"></textarea>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-sm font-medium mb-1.5">Urutan</label>
                <input type="number" name="sort_order" value="0" min="0" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            </div>
            <button class="px-5 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium w-fit">Tambah Cerita</button>
        </div>
    </form>
</div>

{{-- Daftar Cerita --}}
<div class="space-y-4">
    @forelse($stories as $story)
        <div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm">
            <form method="POST" action="{{ route('customer.invitations.stories.update', [$invitation, $story]) }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold">{{ $story->title }}</h3>
                    <button type="button" onclick="if(confirm('Hapus cerita ini?')) document.getElementById('del-story-{{ $story->id }}').submit()"
                        class="text-xs text-red-600 hover:underline">Hapus</button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-medium mb-1">Judul</label>
                        <input type="text" name="title" value="{{ $story->title }}" required class="w-full px-3 py-2 rounded-lg border border-neutral-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Tanggal</label>
                        <input type="date" name="story_date" value="{{ $story->story_date?->format('Y-m-d') }}" class="w-full px-3 py-2 rounded-lg border border-neutral-300 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Deskripsi</label>
                    <textarea name="description" rows="2" class="w-full px-3 py-2 rounded-lg border border-neutral-300 text-sm">{{ $story->description }}</textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                    <div>
                        <label class="block text-xs font-medium mb-1">Urutan</label>
                        <input type="number" name="sort_order" value="{{ $story->sort_order }}" min="0" class="w-full px-3 py-2 rounded-lg border border-neutral-300 text-sm">
                    </div>
                    <button class="px-4 py-2 rounded-lg bg-neutral-900 text-white text-xs font-medium w-fit">Simpan Perubahan</button>
                </div>
            </form>
            <form id="del-story-{{ $story->id }}" method="POST" action="{{ route('customer.invitations.stories.destroy', [$invitation, $story]) }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-neutral-200 p-10 text-center text-sm text-neutral-500">
            Belum ada cerita. Tambahkan kisah pertama Anda di atas.
        </div>
    @endforelse
</div>
@endsection