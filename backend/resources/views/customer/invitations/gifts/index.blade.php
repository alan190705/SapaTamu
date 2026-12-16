@extends('layouts.dashboard')

@section('title', 'Rekening Hadiah')
@section('subtitle', 'Kelola rekening tujuan untuk tamu yang ingin mengirim hadiah.')

@section('content')
<div class="mb-4">
    <a href="{{ route('customer.invitations.index') }}" class="text-sm text-neutral-600 hover:text-neutral-900">&larr; Kembali ke daftar undangan</a>
</div>

@if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 text-red-700 text-sm">{{ $errors->first() }}</div>
@endif

{{-- Form Tambah --}}
<div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm mb-6">
    <h2 class="text-sm font-semibold text-neutral-900 mb-4">Tambah Rekening Baru</h2>
    <form method="POST" action="{{ route('customer.invitations.gifts.store', $invitation) }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1.5">Nama Bank / E-Wallet</label>
                <input type="text" name="bank_name" required placeholder="BCA / Mandiri / GoPay"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1.5">Nomor Rekening</label>
                <input type="text" name="account_number" required placeholder="1234567890"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1.5">Atas Nama</label>
                <input type="text" name="account_holder" required placeholder="Nama Pemilik Rekening"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            </div>
        </div>
        <div class="flex items-end gap-3">
            <div class="w-32">
                <label class="block text-sm font-medium mb-1.5">Urutan</label>
                <input type="number" name="sort_order" value="0" min="0"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            </div>
            <button class="px-5 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium">Tambah Rekening</button>
        </div>
    </form>
</div>

{{-- Daftar Rekening --}}
<div class="space-y-4">
    @forelse($accounts as $account)
        <div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm">
            <form method="POST" action="{{ route('customer.invitations.gifts.update', [$invitation, $account]) }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold">{{ $account->bank_name }} &mdash; {{ $account->account_number }}</h3>
                    <button type="button" onclick="if(confirm('Hapus rekening ini?')) document.getElementById('del-gift-{{ $account->id }}').submit()"
                        class="text-xs text-red-600 hover:underline">Hapus</button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-medium mb-1">Nama Bank</label>
                        <input type="text" name="bank_name" value="{{ $account->bank_name }}" required class="w-full px-3 py-2 rounded-lg border border-neutral-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Nomor Rekening</label>
                        <input type="text" name="account_number" value="{{ $account->account_number }}" required class="w-full px-3 py-2 rounded-lg border border-neutral-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Atas Nama</label>
                        <input type="text" name="account_holder" value="{{ $account->account_holder }}" required class="w-full px-3 py-2 rounded-lg border border-neutral-300 text-sm">
                    </div>
                </div>
                <div class="flex items-end gap-3">
                    <div class="w-32">
                        <label class="block text-xs font-medium mb-1">Urutan</label>
                        <input type="number" name="sort_order" value="{{ $account->sort_order }}" min="0" class="w-full px-3 py-2 rounded-lg border border-neutral-300 text-sm">
                    </div>
                    <button class="px-4 py-2 rounded-lg bg-neutral-900 text-white text-xs font-medium">Simpan Perubahan</button>
                </div>
            </form>
            <form id="del-gift-{{ $account->id }}" method="POST" action="{{ route('customer.invitations.gifts.destroy', [$invitation, $account]) }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-neutral-200 p-10 text-center text-sm text-neutral-500">
            Belum ada rekening hadiah. Tambahkan di atas.
        </div>
    @endforelse
</div>
@endsection