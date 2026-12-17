@extends('layouts.dashboard')

@section('title', 'Pembayaran Undangan')
@section('subtitle', 'Bayar per undangan untuk mengaktifkan publikasi dan membagikan link ke tamu.')

@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400;1,500&display=swap" rel="stylesheet">
<style>
    .db { --green: #2b3a33; --gold: #b08d57; --line: #e4e1da; --muted: #6f6d67; }
    .db .serif { font-family: 'Cormorant Garamond', Georgia, serif; }
</style>

<div class="db space-y-6 max-w-4xl">
    @if($errors->any())
        <div role="alert" class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    @if($unpaidInvitations->isEmpty())
        <div class="rounded-2xl border border-[var(--line)] bg-white p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-[var(--green)]">Belum ada undangan yang menunggu pembayaran</p>
                <p class="text-xs text-[var(--muted)] mt-0.5">Buat undangan baru terlebih dahulu, lalu selesaikan pembayaran saat menyimpan.</p>
            </div>
            <a href="{{ route('customer.invitations.create') }}"
               class="inline-flex items-center justify-center rounded-full bg-[var(--green)] px-5 py-2.5 text-sm font-medium text-white hover:opacity-90 shrink-0">
                Buat Undangan
            </a>
        </div>
    @else
        @if($pendingPayment)
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-amber-900">
                        Pembayaran menunggu verifikasi ({{ $pendingPayment->reference }})
                    </p>
                    <p class="text-xs text-amber-700 mt-0.5">
                        Undangan: <strong>{{ $selectedInvitation->title }}</strong>.
                        @if($pendingPayment->proof_path)
                            Bukti transfer sudah diunggah. Mohon tunggu verifikasi admin.
                        @else
                            Segera selesaikan transfer dan unggah bukti pembayaran Anda.
                        @endif
                    </p>
                </div>
                <a href="{{ route('customer.checkout.show', $pendingPayment) }}"
                   class="inline-flex items-center justify-center rounded-full bg-amber-700 px-5 py-2.5 text-sm font-medium text-white hover:opacity-90 shrink-0">
                    Lihat Detail Pembayaran
                </a>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
            {{-- Ringkasan Tagihan Undangan --}}
            <div class="lg:col-span-2 rounded-2xl border border-[var(--line)] bg-white p-6 space-y-4">
                <p class="text-xs uppercase tracking-widest text-[var(--gold)] font-medium">Pembayaran Per Undangan</p>
                <h2 class="serif text-3xl font-medium text-[var(--green)]">
                    {{ $selectedInvitation?->title ?? 'Undangan Digital' }}
                </h2>
                @if($selectedInvitation)
                    <p class="text-xs text-[var(--muted)]">/{{ $selectedInvitation->slug }}</p>
                @endif

                <div class="pt-3 border-t border-[var(--line)]">
                    <p class="text-xs text-[var(--muted)]">Biaya Publikasi Undangan</p>
                    <p class="serif text-4xl font-semibold text-[var(--green)] mt-1">
                        @if($price === 0)
                            Gratis
                        @else
                            Rp {{ number_format($price, 0, ',', '.') }}
                        @endif
                    </p>
                    <p class="text-xs text-[var(--muted)] mt-1">Sekali bayar untuk 1 undangan ini.</p>
                </div>

                <ul class="pt-3 border-t border-[var(--line)] space-y-2 text-sm text-neutral-700">
                    <li>&#10003; Semua fitur builder undangan</li>
                    <li>&#10003; Galeri foto, musik &amp; rekening hadiah</li>
                    <li>&#10003; Daftar tamu, link personal, RSVP &amp; ucapan</li>
                    <li>&#10003; Statistik kunjungan real-time</li>
                </ul>
            </div>

            {{-- Form Checkout --}}
            <div class="lg:col-span-3 rounded-2xl border border-[var(--line)] bg-white p-6">
                <h3 class="serif text-2xl font-medium text-[var(--green)] mb-4">Konfirmasi Pembayaran</h3>

                @if($methods->isEmpty())
                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                        Belum ada metode transfer manual yang aktif. Silakan hubungi admin.
                    </div>
                @else
                    <form method="POST" action="{{ route('customer.checkout.store') }}" enctype="multipart/form-data" class="space-y-5">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium text-neutral-800 mb-1.5">Pilih Undangan</label>
                            <select name="invitation_id" required
                                    onchange="if(this.value) window.location='{{ route('customer.checkout.index') }}?invitation='+this.value"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-[var(--line)] text-sm bg-white">
                                @foreach($unpaidInvitations as $inv)
                                    <option value="{{ $inv->id }}" {{ (int) old('invitation_id', $selectedInvitation?->id) === (int) $inv->id ? 'selected' : '' }}>
                                        {{ $inv->title }} (/{{ $inv->slug }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-neutral-800 mb-2">Metode Transfer Manual</label>
                            <div class="space-y-3">
                                @foreach($methods as $method)
                                    @php
                                        $selectedId = old('payment_method_id', $methods->first()->id);
                                        $cfg = $method->config ?? [];
                                    @endphp
                                    <label class="block cursor-pointer">
                                        <input type="radio" name="payment_method_id" value="{{ $method->id }}"
                                               class="peer sr-only" {{ (string) $selectedId === (string) $method->id ? 'checked' : '' }}>
                                        <div class="rounded-xl border border-[var(--line)] p-4 peer-checked:border-[var(--green)] peer-checked:ring-2 peer-checked:ring-[var(--green)]/15 hover:bg-neutral-50 transition">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="text-sm font-semibold text-[var(--green)]">{{ $method->name }}</span>
                                                <span class="text-xs px-2.5 py-0.5 rounded-full bg-neutral-100 text-neutral-600">Transfer Manual</span>
                                            </div>
                                            @if(!empty($cfg['bank_name']) || !empty($cfg['account_number']))
                                                <p class="mt-2 text-xs text-[var(--muted)]">
                                                    {{ $cfg['bank_name'] ?? '-' }} &middot;
                                                    <span class="font-mono text-neutral-800">{{ $cfg['account_number'] ?? '-' }}</span>
                                                    @if(!empty($cfg['account_holder']))
                                                        a.n. {{ $cfg['account_holder'] }}
                                                    @endif
                                                </p>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        @if($price > 0)
                            <div>
                                <label class="block text-sm font-medium text-neutral-800 mb-1.5">
                                    Bukti Transfer <span class="text-xs font-normal text-[var(--muted)]">(opsional, bisa diunggah nanti)</span>
                                </label>
                                <input type="file" name="proof" accept=".jpg,.jpeg,.png,.webp,.pdf"
                                       class="block w-full text-sm text-neutral-700 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-medium file:bg-neutral-100 file:text-neutral-800 hover:file:bg-neutral-200">
                                <p class="mt-1 text-xs text-[var(--muted)]">Format: JPG, PNG, WEBP, atau PDF (maks. 4 MB).</p>
                            </div>
                        @endif

                        <div class="pt-2">
                            <button type="submit"
                                    @if($pendingPayment) disabled @endif
                                    class="w-full sm:w-auto inline-flex items-center justify-center rounded-full bg-[var(--green)] px-6 py-2.5 text-sm font-medium text-white hover:opacity-90 transition disabled:opacity-50 disabled:cursor-not-allowed">
                                {{ $price === 0 ? 'Aktifkan Undangan' : 'Buat Pembayaran' }}
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endif

    {{-- Riwayat Pembayaran --}}
    @if($latestPayments->isNotEmpty())
        <div class="rounded-2xl border border-[var(--line)] bg-white p-6">
            <h3 class="serif text-2xl font-medium text-[var(--green)] mb-4">Riwayat Pembayaran</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs uppercase text-[var(--muted)] border-b border-[var(--line)]">
                        <tr>
                            <th class="py-2.5 pr-4">Referensi</th>
                            <th class="py-2.5 pr-4">Undangan</th>
                            <th class="py-2.5 pr-4">Metode</th>
                            <th class="py-2.5 pr-4">Nominal</th>
                            <th class="py-2.5 pr-4">Status</th>
                            <th class="py-2.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--line)]">
                        @foreach($latestPayments as $item)
                            @php
                                $badge = match($item->status) {
                                    'verified' => 'bg-emerald-50 text-emerald-700',
                                    'rejected' => 'bg-red-50 text-red-700',
                                    default => 'bg-amber-50 text-amber-700',
                                };
                            @endphp
                            <tr>
                                <td class="py-3 pr-4 font-mono text-xs">{{ $item->reference }}</td>
                                <td class="py-3 pr-4">{{ $item->invitation->title ?? '-' }}</td>
                                <td class="py-3 pr-4">{{ $item->method->name ?? '-' }}</td>
                                <td class="py-3 pr-4 font-medium">Rp {{ number_format($item->amount, 0, ',', '.') }}</td>
                                <td class="py-3 pr-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $badge }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('customer.checkout.show', $item) }}" class="text-xs font-medium text-[var(--green)] hover:underline">
                                        Detail &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
