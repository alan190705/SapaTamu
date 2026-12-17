@extends('layouts.dashboard')

@section('title', 'Tambah Template')
@section('subtitle', 'Tambahkan template undangan baru.')

@section('content')
<form method="POST" action="{{ route('admin.templates.store') }}" class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-4 max-w-2xl">
    @csrf
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1.5">Nama Template</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">Slug (opsional)</label>
            <input type="text" name="slug" value="{{ old('slug') }}" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1.5">Kategori</label>
        <select name="template_category_id" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            <option value="">-- Tanpa Kategori --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('template_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1.5">Deskripsi</label>
        <textarea name="description" rows="2" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">{{ old('description') }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1.5">Preview Image (URL/Path)</label>
            <input type="text" name="preview_image" value="{{ old('preview_image') }}" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">View Path (Blade)</label>
            <input type="text" name="view_path" list="template-view-paths" value="{{ old('view_path') }}" placeholder="templates.emerald-garden" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            <datalist id="template-view-paths">
                <option value="templates.emerald-garden">
                <option value="templates.rose-blush">
                <option value="templates.midnight-gold">
                <option value="templates.rustic-olive">
                <option value="templates.pure-minimal">
                <option value="templates.royal-burgundy">
                <option value="templates.default">
            </datalist>
        </div>
    </div>

    <div class="flex gap-6">
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_premium" value="1" {{ old('is_premium') ? 'checked' : '' }}> Premium
        </label>
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" checked> Aktif
        </label>
    </div>

    <div class="pt-4 flex gap-3">
        <button class="px-5 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium">Simpan</button>
        <a href="{{ route('admin.templates.index') }}" class="px-5 py-2.5 rounded-lg border border-neutral-300 text-sm">Batal</a>
    </div>
</form>
@endsection