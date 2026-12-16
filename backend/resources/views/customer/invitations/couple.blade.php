@extends('layouts.dashboard')

@section('title', 'Data Mempelai')
@section('subtitle', 'Lengkapi informasi kedua mempelai.')

@section('content')
<div class="mb-4">
    <a href="{{ route('customer.invitations.index') }}" class="text-sm text-neutral-600 hover:text-neutral-900">&larr; Kembali ke daftar undangan</a>
</div>

@if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 text-red-700 text-sm">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('customer.invitations.couple.update', $invitation) }}" class="space-y-6">
    @csrf
    @method('PUT')

    {{-- Mempelai Pria --}}
    <div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-4">
        <h2 class="text-sm font-semibold text-neutral-900">Mempelai Pria</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1.5">Nama Lengkap</label>
                <input type="text" name="groom_name" value="{{ old('groom_name', $couple->groom_name ?? '') }}" required
                    class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1.5">Nama Panggilan</label>
                <input type="text" name="groom_nickname" value="{{ old('groom_nickname', $couple->groom_nickname ?? '') }}"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">Orang Tua</label>
            <textarea name="groom_parents" rows="2" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">{{ old('groom_parents', $couple->groom_parents ?? '') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">Bio Singkat</label>
            <textarea name="groom_bio" rows="2" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">{{ old('groom_bio', $couple->groom_bio ?? '') }}</textarea>
        </div>
    </div>

    {{-- Mempelai Wanita --}}
    <div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-4">
        <h2 class="text-sm font-semibold text-neutral-900">Mempelai Wanita</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1.5">Nama Lengkap</label>
                <input type="text" name="bride_name" value="{{ old('bride_name', $couple->bride_name ?? '') }}" required
                    class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1.5">Nama Panggilan</label>
                <input type="text" name="bride_nickname" value="{{ old('bride_nickname', $couple->bride_nickname ?? '') }}"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">Orang Tua</label>
            <textarea name="bride_parents" rows="2" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">{{ old('bride_parents', $couple->bride_parents ?? '') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">Bio Singkat</label>
            <textarea name="bride_bio" rows="2" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">{{ old('bride_bio', $couple->bride_bio ?? '') }}</textarea>
        </div>
    </div>

    <div class="flex gap-3">
        <button class="px-5 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium">Simpan Data Mempelai</button>
        <a href="{{ route('customer.invitations.index') }}" class="px-5 py-2.5 rounded-lg border border-neutral-300 text-sm">Batal</a>
    </div>
</form>
@endsection
