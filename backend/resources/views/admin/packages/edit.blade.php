@extends('layouts.dashboard')

@section('title', 'Edit Paket')
@section('subtitle', 'Perbarui detail paket langganan.')

@section('content')
<form method="POST" action="{{ route('admin.packages.update', $package) }}" class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-4 max-w-3xl">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1.5">Nama Paket</label>
            <input type="text" name="name" value="{{ old('name', $package->name) }}" required
                class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $package->slug) }}" required
                class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1.5">Deskripsi</label>
        <textarea name="description" rows="2" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">{{ old('description', $package->description) }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1.5">Harga (Rp)</label>
            <input type="number" name="price" value="{{ old('price', $package->price) }}" required min="0"
                class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">Durasi (hari)</label>
            <input type="number" name="duration_days" value="{{ old('duration_days', $package->duration_days) }}" required min="1"
                class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">Maks Undangan</label>
            <input type="number" name="max_invitations" value="{{ old('max_invitations', $package->max_invitations) }}" required min="1"
                class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1.5">Urutan</label>
            <input type="number" name="sort_order" value="{{ old('sort_order', $package->sort_order) }}" min="0"
                class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
        <div class="flex items-end">
            <label class="inline-flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_active" value="1" {{ $package->is_active ? 'checked' : '' }}>
                <span>Aktif</span>
            </label>
        </div>
    </div>

    <div class="pt-2 border-t border-neutral-200">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-sm font-semibold text-neutral-900">Fitur Paket</h3>
            <button type="button" onclick="addFeatureRow()" class="text-xs px-3 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-200">+ Tambah Fitur</button>
        </div>
        <div id="features-container" class="space-y-2">
            @foreach($package->features as $f)
                <div class="grid grid-cols-12 gap-2 items-center">
                    <input type="text" name="features[][key]" value="{{ $f->feature_key }}" class="col-span-3 px-3 py-2 rounded-lg border border-neutral-300 text-sm">
                    <input type="text" name="features[][label]" value="{{ $f->feature_label }}" class="col-span-4 px-3 py-2 rounded-lg border border-neutral-300 text-sm">
                    <input type="text" name="features[][value]" value="{{ $f->value }}" class="col-span-4 px-3 py-2 rounded-lg border border-neutral-300 text-sm">
                    <button type="button" onclick="this.parentElement.remove()" class="col-span-1 text-xs text-red-600 hover:underline">Hapus</button>
                </div>
            @endforeach
        </div>
    </div>

    <div class="pt-4 flex gap-3">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium">Simpan Perubahan</button>
        <a href="{{ route('admin.packages.index') }}" class="px-5 py-2.5 rounded-lg border border-neutral-300 text-sm">Batal</a>
    </div>
</form>

<script>
function addFeatureRow(key = '', label = '', value = '') {
    const container = document.getElementById('features-container');
    const row = document.createElement('div');
    row.className = 'grid grid-cols-12 gap-2 items-center';
    row.innerHTML = `
        <input type="text" name="features[][key]" value="${key}" placeholder="key" class="col-span-3 px-3 py-2 rounded-lg border border-neutral-300 text-sm">
        <input type="text" name="features[][label]" value="${label}" placeholder="Label" class="col-span-4 px-3 py-2 rounded-lg border border-neutral-300 text-sm">
        <input type="text" name="features[][value]" value="${value}" placeholder="Nilai" class="col-span-4 px-3 py-2 rounded-lg border border-neutral-300 text-sm">
        <button type="button" onclick="this.parentElement.remove()" class="col-span-1 text-xs text-red-600 hover:underline">Hapus</button>
    `;
    container.appendChild(row);
}
</script>
@endsection
