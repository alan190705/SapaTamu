@extends('layouts.dashboard')

@section('title', 'Musik Undangan')
@section('subtitle', 'Pilih musik latar untuk undangan Anda.')

@section('content')
<div class="mb-4">
    <a href="{{ route('customer.invitations.index') }}" class="text-sm text-neutral-600 hover:text-neutral-900">&larr; Kembali ke daftar undangan</a>
</div>

@if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 text-red-700 text-sm">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('customer.invitations.music.update', $invitation) }}" enctype="multipart/form-data"
      class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-4 max-w-2xl">
    @csrf
    @method('PUT')

    <div>
        <label class="block text-sm font-medium mb-1.5">Judul Lagu (opsional)</label>
        <input type="text" name="title" value="{{ old('title', $music->title ?? '') }}" placeholder="Nama lagu & artis"
            class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1.5">Link YouTube (opsional)</label>
        <input type="url" name="youtube_url" value="{{ old('youtube_url', $music->youtube_url ?? '') }}" placeholder="https://www.youtube.com/watch?v=..."
            class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        <p class="text-xs text-neutral-500 mt-1">Tempel link video YouTube. Sistem akan memutar audionya bila memungkinkan.</p>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1.5">Atau Unggah File Audio (MP3/WAV/OGG, maks 5 MB)</label>
        <input type="file" name="audio" accept=".mp3,.wav,.ogg,audio/*" class="w-full text-sm">
        @if($music && $music->file_path)
            <div class="mt-2 flex items-center gap-3">
                <audio controls src="{{ asset('storage/'.$music->file_path) }}" class="h-9"></audio>
                <button type="button"
                        onclick="if(confirm('Hapus file audio?')) document.getElementById('del-audio').submit()"
                        class="text-xs text-red-600 hover:underline">Hapus audio</button>
            </div>
        @endif
    </div>

    <label class="inline-flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" {{ ($music->is_active ?? true) ? 'checked' : '' }}>
        <span>Aktifkan musik di undangan</span>
    </label>

    <div class="pt-4 flex gap-3">
        <button class="px-5 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium">Simpan</button>
        <a href="{{ route('customer.invitations.index') }}" class="px-5 py-2.5 rounded-lg border border-neutral-300 text-sm">Batal</a>
    </div>
</form>

@if($music && $music->file_path)
    <form id="del-audio" method="POST" action="{{ route('customer.invitations.music.destroy-audio', $invitation) }}" class="hidden">
        @csrf
        @method('DELETE')
    </form>
@endif
@endsection