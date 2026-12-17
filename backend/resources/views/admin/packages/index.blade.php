@extends('layouts.dashboard')

@section('title', 'Harga Undangan')
@section('subtitle', 'Atur harga flat per undangan yang dibayar customer saat membuat undangan.')

@section('content')
@if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 text-red-700 text-sm max-w-4xl">{{ $errors->first() }}</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-5 gap-6 max-w-5xl">
    {{-- Form Ubah Harga --}}
    <div class="lg:col-span-3 space-y-6">
        <form method="POST" action="{{ route('admin.packages.update-price') }}" class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-5">
            @csrf
            @method('PUT')

            <div class="flex items-start justify-between gap-4 border-b border-neutral-100 pb-4">
                <div>
                    <p class="text-xs uppercase tracking-wider text-neutral-500">Harga Aktif Saat Ini</p>
                    <p class="mt-1 text-3xl font-semibold text-neutral-900">
                        {{ $invitationPrice === 0 ? 'Gratis' : 'Rp '.number_format($invitationPrice, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-neutral-500 mt-1">Berlaku untuk setiap pembuatan undangan baru (bayar sekali per undangan).</p>
                </div>
            </div>

            <div>
                <label for="invitation_price" class="block text-sm font-medium text-neutral-800 mb-1.5">
                    Nominal Harga Undangan (Rp)
                </label>
                <input id="invitation_price" type="number" name="invitation_price" min="0" step="1000" required
                       value="{{ old('invitation_price', $invitationPrice) }}"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm font-medium">
                <p class="text-xs text-neutral-500 mt-1.5">Isi <code>0</code> jika ingin menggratiskan pembuatan undangan.</p>
            </div>

            <div>
                <p class="text-xs font-medium text-neutral-500 mb-2">Pilih Cepat:</p>
                <div class="flex flex-wrap gap-2">
                    @foreach([0 => 'Gratis (Rp 0)', 49000 => 'Rp 49.000', 99000 => 'Rp 99.000', 149000 => 'Rp 149.000', 199000 => 'Rp 199.000'] as $preset => $label)
                        <button type="button" data-price-preset="{{ $preset }}"
                                class="px-3 py-1.5 rounded-full border border-neutral-200 text-xs font-medium text-neutral-700 hover:border-neutral-900 hover:text-neutral-900 transition">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="pt-2 flex items-center gap-3">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium hover:bg-neutral-800 transition">
                    Simpan Harga
                </button>
            </div>
        </form>

        {{-- Ringkasan Transaksi --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-neutral-200 p-4">
                <p class="text-xs text-neutral-500">Pembayaran Verified</p>
                <p class="mt-1 text-xl font-semibold text-neutral-900">{{ $summary['verified_count'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-neutral-200 p-4">
                <p class="text-xs text-neutral-500">Menunggu Verifikasi</p>
                <p class="mt-1 text-xl font-semibold text-amber-600">{{ $summary['pending_count'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-neutral-200 p-4">
                <p class="text-xs text-neutral-500">Total Pendapatan</p>
                <p class="mt-1 text-xl font-semibold text-emerald-600">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    {{-- Preview Tampilan Customer --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm space-y-4">
            <p class="text-xs uppercase tracking-widest text-[#b08d57] font-medium">Preview Checkout Customer</p>
            <h3 class="text-xl font-semibold text-[#2b3a33]">Pembayaran Per Undangan</h3>

            <div class="pt-3 border-t border-neutral-100">
                <p class="text-xs text-neutral-500">Biaya Publikasi Undangan</p>
                <p id="price-preview" class="text-3xl font-semibold text-[#2b3a33] mt-1">
                    {{ $invitationPrice === 0 ? 'Gratis' : 'Rp '.number_format($invitationPrice, 0, ',', '.') }}
                </p>
                <p class="text-xs text-neutral-500 mt-1">Sekali bayar untuk 1 undangan.</p>
            </div>

            <ul class="pt-3 border-t border-neutral-100 space-y-2 text-sm text-neutral-700">
                <li>&#10003; Semua template undangan</li>
                <li>&#10003; Semua fitur builder undangan</li>
                <li>&#10003; Galeri foto, musik &amp; rekening hadiah</li>
                <li>&#10003; Daftar tamu, link personal, RSVP &amp; ucapan</li>
                <li>&#10003; Statistik kunjungan real-time</li>
            </ul>
        </div>
    </div>
</div>

<script>
    (function () {
        const input = document.getElementById('invitation_price');
        const preview = document.getElementById('price-preview');
        const formatRp = (val) => {
            const n = Math.max(0, parseInt(val || '0', 10) || 0);
            return n === 0 ? 'Gratis' : 'Rp ' + n.toLocaleString('id-ID');
        };

        input?.addEventListener('input', () => {
            preview.textContent = formatRp(input.value);
        });

        document.querySelectorAll('[data-price-preset]').forEach((btn) => {
            btn.addEventListener('click', () => {
                input.value = btn.dataset.pricePreset;
                preview.textContent = formatRp(input.value);
            });
        });
    })();
</script>
@endsection
