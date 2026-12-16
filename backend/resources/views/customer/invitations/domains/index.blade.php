@extends('layouts.dashboard')

@section('title', 'Domain Undangan')
@section('subtitle', 'Kelola URL dan domain untuk undangan Anda.')

@section('content')
<div class="mb-4">
    <a href="{{ route('customer.invitations.index') }}" class="text-sm text-neutral-600 hover:text-neutral-900">&larr; Kembali ke daftar undangan</a>
</div>

{{-- URL Otomatis --}}
<div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm mb-6 space-y-4">
    <h2 class="text-sm font-semibold text-neutral-900">URL Undangan</h2>

    <div>
        <p class="text-xs text-neutral-500">Mode aktif: <span class="font-medium uppercase">{{ $mode }}</span></p>
    </div>

    <div>
        <p class="text-xs text-neutral-500">URL Path</p>
        <a href="{{ $pathUrl }}" target="_blank" class="text-sm text-blue-600 hover:underline break-all">{{ $pathUrl }}</a>
    </div>

    @if($subdomainUrl)
        <div>
            <p class="text-xs text-neutral-500">URL Subdomain</p>
            <a href="{{ $subdomainUrl }}" target="_blank" class="text-sm text-blue-600 hover:underline break-all">{{ $subdomainUrl }}</a>
            <p class="text-[11px] text-neutral-400 mt-1">Aktif hanya jika DNS wildcard *.domain sudah diatur di server.</p>
        </div>
    @endif
</div>

{{-- Custom Domain --}}
<div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm mb-6">
    <h2 class="text-sm font-semibold text-neutral-900 mb-4">Tambah Custom Domain</h2>

    @if($errors->any())
        <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 text-red-700 text-sm">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('customer.invitations.domains.store', $invitation) }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1.5">Domain (mis. undangan-anda.com)</label>
            <input type="text" name="domain" value="{{ old('domain') }}" required
                placeholder="undangan-anda.com"
                class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            <p class="text-xs text-neutral-500 mt-1">Arahkan DNS (A / CNAME) domain Anda ke server SapaTamu lalu tunggu verifikasi admin.</p>
        </div>
        <button class="px-5 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium">Tambah Domain</button>
    </form>
</div>

{{-- Daftar Domain --}}
<div class="bg-white rounded-2xl border border-neutral-200 shadow-sm overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-neutral-50 text-neutral-500 text-xs uppercase">
            <tr>
                <th class="px-6 py-3">Domain</th>
                <th class="px-6 py-3">Status</th>
                <th class="px-6 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-100">
            @forelse($domains as $d)
                <tr>
                    <td class="px-6 py-4 font-mono text-sm">{{ $d->domain }}</td>
                    <td class="px-6 py-4">
                        <span class="text-xs px-2 py-1 rounded-full {{ $d->is_verified ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $d->is_verified ? 'Terverifikasi' : 'Menunggu Verifikasi' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <form method="POST" action="{{ route('customer.invitations.domains.destroy', [$invitation, $d]) }}" onsubmit="return confirm('Hapus domain ini?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="px-6 py-10 text-center text-neutral-500">Belum ada custom domain.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection