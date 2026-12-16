@extends('layouts.dashboard')

@section('title', 'Pengaturan Tampilan')
@section('subtitle', 'Atur warna dan komponen yang tampil di undangan.')

@section('content')
<div class="mb-4">
    <a href="{{ route('customer.invitations.index') }}" class="text-sm text-neutral-600 hover:text-neutral-900">&larr; Kembali ke daftar undangan</a>
</div>

@if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 text-red-700 text-sm">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('customer.invitations.settings.update', $invitation) }}" class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-6 max-w-2xl">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1.5">Warna Utama</label>
            <input type="text" name="primary_color" value="{{ old('primary_color', $setting->primary_color ?? '#111827') }}" placeholder="#111827"
                class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            <p class="text-xs text-neutral-500 mt-1">Kode hex, mis. #111827</p>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">Warna Sekunder</label>
            <input type="text" name="secondary_color" value="{{ old('secondary_color', $setting->secondary_color ?? '#9CA3AF') }}" placeholder="#9CA3AF"
                class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            <p class="text-xs text-neutral-500 mt-1">Kode hex, mis. #9CA3AF</p>
        </div>
    </div>

    <div class="pt-2 border-t border-neutral-200 space-y-3">
        <h3 class="text-sm font-semibold text-neutral-900">Komponen Undangan</h3>

        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="show_gallery" value="1" {{ ($setting->show_gallery ?? true) ? 'checked' : '' }}>
            <span>Tampilkan Galeri Foto</span>
        </label>
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="show_gift" value="1" {{ ($setting->show_gift ?? true) ? 'checked' : '' }}>
            <span>Tampilkan Rekening Hadiah</span>
        </label>
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="show_rsvp" value="1" {{ ($setting->show_rsvp ?? true) ? 'checked' : '' }}>
            <span>Tampilkan RSVP Kehadiran</span>
        </label>
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="show_wishes" value="1" {{ ($setting->show_wishes ?? true) ? 'checked' : '' }}>
            <span>Tampilkan Ucapan &amp; Doa</span>
        </label>
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="show_countdown" value="1" {{ ($setting->show_countdown ?? true) ? 'checked' : '' }}>
            <span>Tampilkan Countdown Acara</span>
        </label>
    </div>

    <div class="pt-4 flex gap-3">
        <button class="px-5 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium">Simpan Pengaturan</button>
        <a href="{{ route('customer.invitations.index') }}" class="px-5 py-2.5 rounded-lg border border-neutral-300 text-sm">Batal</a>
    </div>
</form>
@endsection