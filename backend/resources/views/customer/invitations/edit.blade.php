@extends('layouts.dashboard')

@section('title', 'Edit Undangan')
@section('subtitle', 'Perbarui detail undangan Anda.')

@section('content')
<form method="POST" action="{{ route('customer.invitations.update', $invitation) }}" class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-4 max-w-2xl">
    @csrf @method('PUT')

    <div>
        <label class="block text-sm font-medium mb-1.5">Judul Undangan</label>
        <input type="text" name="title" value="{{ old('title', $invitation->title) }}" required
            class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1.5">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $invitation->slug) }}" required
            class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
    </div>

    <div>
        <label class="block text-sm font-medium mb-1.5">Template</label>
        <select name="template_id" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            <option value="">-- Pilih template --</option>
            @foreach($templates as $tpl)
                <option value="{{ $tpl->id }}" {{ $invitation->template_id == $tpl->id ? 'selected' : '' }}>{{ $tpl->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="pt-4 flex gap-3">
        <button class="px-5 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium">Simpan Perubahan</button>
        <a href="{{ route('customer.invitations.index') }}" class="px-5 py-2.5 rounded-lg border border-neutral-300 text-sm">Batal</a>
    </div>
</form>
@endsection