@extends('layouts.dashboard')

@section('title', 'Buat Undangan Baru')
@section('subtitle', 'Isi detail undangan dan pilih template, lalu lanjut ke pembayaran.')

@section('content')
<div class="space-y-5 max-w-2xl">
    @if($errors->any())
        <div role="alert" class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="rounded-2xl border border-[#e4e1da] bg-[#FAF8F3] px-5 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <p class="text-xs uppercase tracking-wider text-[#b08d57] font-medium">Biaya Pembuatan Undangan</p>
            <p class="text-sm text-neutral-700 mt-0.5">
                @if($price === 0)
                    Saat ini pembuatan undangan tidak dikenakan biaya.
                @else
                    Setelah klik simpan, draft undangan dibuat dan Anda akan diarahkan ke halaman pembayaran.
                @endif
            </p>
        </div>
        <p class="text-xl font-semibold text-[#2b3a33] shrink-0">
            {{ $price === 0 ? 'Gratis' : 'Rp '.number_format($price, 0, ',', '.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('customer.invitations.store') }}" class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-4">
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
            <x-template-picker :templates="$templates" :selected="old('template_id', session('chosen_template'))" />
        </div>

        <div class="pt-4 flex gap-3">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#2b3a33] text-white text-sm font-medium hover:opacity-90 transition">
                {{ $price === 0 ? 'Simpan Draft' : 'Simpan & Lanjut Pembayaran' }}
            </button>
            <a href="{{ route('customer.invitations.index') }}" class="px-5 py-2.5 rounded-lg border border-neutral-300 text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
