@extends('layouts.dashboard')

@section('title', 'Buat Undangan Baru')
@section('subtitle', 'Mulai dengan membuat draft undangan.')

@section('content')
<form method="POST" action="{{ route('customer.invitations.store') }}" class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-4 max-w-2xl">
    @csrf

    <div>
        <label class="block text-sm font-medium mb-1.5">Judul Undangan</label>
        <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Andi & Sari"
            class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        <p class="text-xs text-neutral-500 mt-1">Akan tampil di halaman undangan.</p>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1.5">Slug (opsional)</label>
        <input type="text" name="slug" value="{{ old('slug') }}" placeholder="andi-sari"
            class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        <p class="text-xs text-neutral-500 mt-1">Untuk URL: <code>sapatamu/i/andi-sari</code>. Kosongkan untuk otomatis dari judul.</p>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1.5">Template</label>
        <select name="template_id" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            <option value="">-- Pilih template (opsional) --</option>
            @foreach($templates as $tpl)
                <option value="{{ $tpl->id }}" {{ old('template_id') == $tpl->id ? 'selected' : '' }}>{{ $tpl->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="pt-4 flex gap-3">
        <button class="px-5 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium">Simpan Draft</button>
        <a href="{{ route('customer.invitations.index') }}" class="px-5 py-2.5 rounded-lg border border-neutral-300 text-sm">Batal</a>
    </div>
</form>
@endsection