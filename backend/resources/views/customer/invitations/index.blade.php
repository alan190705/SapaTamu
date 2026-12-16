@extends('layouts.dashboard')

@section('title', 'Undangan Saya')
@section('subtitle', 'Kelola undangan pernikahan digital Anda.')

@section('content')
<div class="mb-4 flex items-center justify-between">
    <div>
        @if(!$hasActiveSubscription)
            <p class="text-sm text-amber-600">Anda belum memiliki paket aktif. Undangan bisa dibuat sebagai draft, tapi belum bisa dipublikasikan.</p>
        @endif
    </div>
    <a href="{{ route('customer.invitations.create') }}" class="px-4 py-2 rounded-lg bg-neutral-900 text-white text-sm font-medium hover:bg-neutral-800">
        + Buat Undangan
    </a>
</div>

@if(session('warning'))
    <div class="mb-4 px-4 py-3 rounded-lg bg-amber-50 text-amber-700 text-sm">{{ session('warning') }}</div>
@endif
@if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 text-red-700 text-sm">{{ $errors->first() }}</div>
@endif

<div class="bg-white rounded-2xl border border-neutral-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-neutral-50 text-neutral-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3">Judul</th>
                    <th class="px-6 py-3">Slug</th>
                    <th class="px-6 py-3">Template</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-100">
                @forelse($invitations as $inv)
                    <tr class="hover:bg-neutral-50">
                        <td class="px-6 py-4 font-medium text-neutral-900">{{ $inv->title }}</td>
                        <td class="px-6 py-4 text-neutral-500">{{ $inv->slug }}</td>
                        <td class="px-6 py-4">{{ $inv->template->name ?? '-' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $inv->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-neutral-100 text-neutral-600' }}">
                                {{ ucfirst($inv->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex flex-wrap justify-end gap-2">
                                <a href="{{ route('customer.invitations.couple.edit', $inv) }}" class="text-xs px-2.5 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-200">Mempelai</a>
                                <a href="{{ route('customer.invitations.events.index', $inv) }}" class="text-xs px-2.5 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-200">Acara</a>
                                <a href="{{ route('customer.invitations.stories.index', $inv) }}" class="text-xs px-2.5 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-200">Cerita</a>
                                <a href="{{ route('customer.invitations.galleries.index', $inv) }}" class="text-xs px-2.5 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-200">Galeri</a>
                                <a href="{{ route('customer.invitations.music.edit', $inv) }}" class="text-xs px-2.5 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-200">Musik</a>
                                <a href="{{ route('customer.invitations.gifts.index', $inv) }}" class="text-xs px-2.5 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-200">Hadiah</a>
                                <a href="{{ route('customer.invitations.settings.edit', $inv) }}" class="text-xs px-2.5 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-200">Tampilan</a>
                                <a href="{{ route('customer.invitations.guests.index', $inv) }}" class="text-xs px-2.5 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-200">Tamu</a>
                                <a href="{{ route('customer.invitations.rsvps.index', $inv) }}" class="text-xs px-2.5 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-200">RSVP</a>
                                <a href="{{ route('customer.invitations.wishes.index', $inv) }}" class="text-xs px-2.5 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-200">Ucapan</a>
                                <a href="{{ route('customer.invitations.statistics.index', $inv) }}" class="text-xs px-2.5 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-200">Statistik</a>
                                <a href="{{ route('customer.invitations.domains.index', $inv) }}" class="text-xs px-2.5 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-200">Domain</a>
                                <a href="{{ route('customer.invitations.preview', $inv) }}" target="_blank" class="text-xs px-2.5 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-200">Preview</a>

                                @if($inv->status === 'published')
                                    <a href="{{ route('public.invitation', $inv->slug) }}" target="_blank" class="text-xs px-2.5 py-1.5 rounded-md bg-blue-50 text-blue-700 hover:bg-blue-100">Buka Publik</a>
                                @endif

                                @if($inv->status !== 'published' && $canPublish)
                                    <form method="POST" action="{{ route('customer.invitations.publish', $inv) }}" class="inline">
                                        @csrf
                                        <button class="text-xs px-2.5 py-1.5 rounded-md bg-emerald-600 text-white hover:bg-emerald-700">Publikasikan</button>
                                    </form>
                                @endif

                                <a href="{{ route('customer.invitations.edit', $inv) }}" class="text-xs px-2.5 py-1.5 rounded-md border border-neutral-300 hover:bg-neutral-50">Edit</a>
                                <form method="POST" action="{{ route('customer.invitations.destroy', $inv) }}" class="inline" onsubmit="return confirm('Hapus undangan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-xs px-2.5 py-1.5 rounded-md text-red-600 hover:bg-red-50">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-neutral-500">Belum ada undangan. Klik "Buat Undangan" untuk mulai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($invitations->hasPages())
        <div class="p-4 border-t border-neutral-200">{{ $invitations->links() }}</div>
    @endif
</div>
@endsection
