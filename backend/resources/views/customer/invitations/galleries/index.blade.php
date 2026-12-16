@extends('layouts.dashboard')

@section('title', 'Galeri Foto')
@section('subtitle', 'Kelola foto-foto galeri undangan Anda.')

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

{{-- Form Upload --}}
<div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm mb-6">
    <h2 class="text-sm font-semibold text-neutral-900 mb-4">Unggah Foto Baru</h2>
    <form method="POST" action="{{ route('customer.invitations.galleries.store', $invitation) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1.5">Pilih Foto (bisa multi)</label>
            <input type="file" name="photos[]" accept="image/*" multiple required class="w-full text-sm">
            <p class="text-xs text-neutral-500 mt-1">Format JPG/PNG/WEBP, maks 4 MB per foto.</p>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">Caption (opsional)</label>
            <input type="text" name="caption" placeholder="Momen bahagia kami"
                class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
        <button class="px-5 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium">Unggah</button>
    </form>
</div>

{{-- Grid Galeri --}}
<div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm">
    <h2 class="text-sm font-semibold text-neutral-900 mb-4">Foto Galeri</h2>
    @if($galleries->isEmpty())
        <p class="text-sm text-neutral-500">Belum ada foto di galeri.</p>
    @else
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($galleries as $gallery)
                <div class="group relative rounded-xl overflow-hidden border border-neutral-200 bg-neutral-100">
                    <img src="{{ asset('storage/'.$gallery->file_path) }}" alt="{{ $gallery->caption ?? 'Galeri' }}" class="w-full h-40 object-cover">
                    <div class="p-2">
                        @if($gallery->caption)
                            <p class="text-xs text-neutral-600 truncate">{{ $gallery->caption }}</p>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('customer.invitations.galleries.destroy', [$invitation, $gallery]) }}"
                          class="absolute top-2 right-2" onsubmit="return confirm('Hapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="h-7 w-7 rounded-full bg-black/70 text-white text-xs hover:bg-black">✕</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection