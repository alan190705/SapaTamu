@extends('layouts.dashboard')

@section('title', 'Pengaturan Website')
@section('subtitle', 'Kelola informasi umum platform SapaTamu.')

@section('content')
@if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 text-red-700 text-sm max-w-3xl">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('admin.settings.update') }}" class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-6 max-w-3xl">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1.5">Nama Situs</label>
            <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name']) }}"
                class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">Tagline</label>
            <input type="text" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline']) }}"
                class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1.5">Deskripsi Situs</label>
        <textarea name="site_description" rows="2" class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">{{ old('site_description', $settings['site_description']) }}</textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1.5">Email Kontak</label>
            <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']) }}"
                class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">No. Telepon</label>
            <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone']) }}"
                class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium mb-1.5">Facebook URL</label>
            <input type="url" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url']) }}"
                class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">Instagram URL</label>
            <input type="url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url']) }}"
                class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">No. WhatsApp</label>
            <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}"
                class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1.5">Harga Undangan (Rp)</label>
        <input type="number" name="invitation_price" min="0" step="1000" required
            value="{{ old('invitation_price', $settings['invitation_price']) }}"
            class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        <p class="text-xs text-neutral-500 mt-1">Harga flat sekali bayar untuk checkout customer. Isi 0 jika gratis.</p>
    </div>

    <div>
        <label class="block text-sm font-medium mb-1.5">Teks Footer</label>
        <input type="text" name="footer_text" value="{{ old('footer_text', $settings['footer_text']) }}"
            class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
    </div>

    <div class="pt-4 flex gap-3">
        <button class="px-5 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium">Simpan Pengaturan</button>
    </div>
</form>
@endsection