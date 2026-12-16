@extends('layouts.dashboard')

@section('title', 'Acara Pernikahan')
@section('subtitle', 'Kelola jadwal acara pernikahan Anda.')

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
    <h2 class="text-sm font-semibold text-neutral-900 mb-4">Tambah Acara Baru</h2>
    <form method="POST" action="{{ route('customer.invitations.events.store', $invitation) }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1.5">Nama Acara</label>
                <input type="text" name="name" required placeholder="Akad / Resepsi"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1.5">Waktu Acara</label>
                <input type="datetime-local" name="event_at" required
                    class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1.5">Nama Lokasi</label>
                <input type="text" name="location_name" placeholder="Gedung / Masjid"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1.5">Link Google Maps (opsional)</label>
                <input type="url" name="maps_url" placeholder="https://maps.google.com/..."
                    class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">Alamat Lengkap</label>
            <textarea name="address" rows="2" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm"></textarea>
        </div>
        <button class="px-5 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium">Tambah Acara</button>
    </form>
</div>

{{-- Daftar Acara --}}
<div class="space-y-4">
    @forelse($events as $event)
        <div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm">
            <form method="POST" action="{{ route('customer.invitations.events.update', [$invitation, $event]) }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold">{{ $event->name }}</h3>
                    <button type="button" onclick="if(confirm('Hapus acara ini?')) document.getElementById('del-{{ $event->id }}').submit()"
                        class="text-xs text-red-600 hover:underline">Hapus</button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium mb-1">Nama Acara</label>
                        <input type="text" name="name" value="{{ $event->name }}" required class="w-full px-3 py-2 rounded-lg border border-neutral-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Waktu</label>
                        <input type="datetime-local" name="event_at" value="{{ $event->event_at?->format('Y-m-d\TH:i') }}" required class="w-full px-3 py-2 rounded-lg border border-neutral-300 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium mb-1">Lokasi</label>
                        <input type="text" name="location_name" value="{{ $event->location_name }}" class="w-full px-3 py-2 rounded-lg border border-neutral-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Link Maps</label>
                        <input type="url" name="maps_url" value="{{ $event->maps_url }}" class="w-full px-3 py-2 rounded-lg border border-neutral-300 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Alamat</label>
                    <textarea name="address" rows="2" class="w-full px-3 py-2 rounded-lg border border-neutral-300 text-sm">{{ $event->address }}</textarea>
                </div>
                <button class="px-4 py-2 rounded-lg bg-neutral-900 text-white text-xs font-medium">Simpan Perubahan</button>
            </form>
            <form id="del-{{ $event->id }}" method="POST" action="{{ route('customer.invitations.events.destroy', [$invitation, $event]) }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-neutral-200 p-10 text-center text-sm text-neutral-500">
            Belum ada acara. Tambahkan acara pertama Anda di atas.
        </div>
    @endforelse
</div>
@endsection