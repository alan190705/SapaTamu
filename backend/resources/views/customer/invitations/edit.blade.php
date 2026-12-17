@extends('layouts.dashboard')

@section('title', 'Edit Undangan')
@section('subtitle', 'Perbarui detail undangan Anda.')

@section('content')
<div class="mb-4">
    <a href="{{ route('customer.invitations.index') }}" class="text-sm text-neutral-600 hover:text-neutral-900">&larr; Kembali ke daftar undangan</a>
</div>

{{-- Navigasi cepat builder --}}
<div class="mb-6 flex flex-wrap gap-2">
    <a href="{{ route('customer.invitations.couple.edit', $invitation) }}" class="px-3 py-1.5 rounded-lg bg-neutral-100 text-sm hover:bg-neutral-200">Data Mempelai</a>
    <a href="{{ route('customer.invitations.events.index', $invitation) }}" class="px-3 py-1.5 rounded-lg bg-neutral-100 text-sm hover:bg-neutral-200">Acara</a>
    <a href="{{ route('customer.invitations.stories.index', $invitation) }}" class="px-3 py-1.5 rounded-lg bg-neutral-100 text-sm hover:bg-neutral-200">Cerita</a>
    <a href="{{ route('customer.invitations.galleries.index', $invitation) }}" class="px-3 py-1.5 rounded-lg bg-neutral-100 text-sm hover:bg-neutral-200">Galeri</a>
    <a href="{{ route('customer.invitations.music.edit', $invitation) }}" class="px-3 py-1.5 rounded-lg bg-neutral-100 text-sm hover:bg-neutral-200">Musik</a>
    <a href="{{ route('customer.invitations.gifts.index', $invitation) }}" class="px-3 py-1.5 rounded-lg bg-neutral-100 text-sm hover:bg-neutral-200">Hadiah</a>
    <a href="{{ route('customer.invitations.settings.edit', $invitation) }}" class="px-3 py-1.5 rounded-lg bg-neutral-100 text-sm hover:bg-neutral-200">Tampilan</a>
    <a href="{{ route('customer.invitations.guests.index', $invitation) }}" class="px-3 py-1.5 rounded-lg bg-neutral-100 text-sm hover:bg-neutral-200">Tamu</a>
    <a href="{{ route('customer.invitations.domains.index', $invitation) }}" class="px-3 py-1.5 rounded-lg bg-neutral-100 text-sm hover:bg-neutral-200">Domain</a>
</div>

<form method="POST" action="{{ route('customer.invitations.update', $invitation) }}" class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-4 max-w-2xl">
    @csrf
    @method('PUT')

    <div>
        <label class="block text-sm font-medium mb-1.5">Judul Undangan</label>
        <input type="text" name="title" value="{{ old('title', $invitation->title) }}" required
            class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1.5">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $invitation->slug) }}" required
            class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        <p class="text-xs text-neutral-500 mt-1">URL publik: /i/{{ $invitation->slug }}</p>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1.5">Template</label>
        <select name="template_id" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            <option value="">-- Pilih template --</option>
            @foreach($templates as $tpl)
                <option value="{{ $tpl->id }}" {{ $invitation->template_id == $tpl->id ? 'selected' : '' }}>
                    {{ $tpl->name }}
                </option>
            @endforeach
        </select>
        <p class="text-xs text-neutral-500 mt-1">Template menentukan tampilan halaman publik undangan.</p>
    </div>

    <div class="pt-4 flex gap-3">
        <button class="px-5 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium">Simpan Perubahan</button>
        <a href="{{ route('customer.invitations.index') }}" class="px-5 py-2.5 rounded-lg border border-neutral-300 text-sm">Batal</a>
    </div>
</form>
@endsection