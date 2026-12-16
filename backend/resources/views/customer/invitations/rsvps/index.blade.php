@extends('layouts.dashboard')

@section('title', 'RSVP Kehadiran')
@section('subtitle', 'Daftar konfirmasi kehadiran dari tamu.')

@section('content')
<div class="mb-4">
    <a href="{{ route('customer.invitations.index') }}" class="text-sm text-neutral-600 hover:text-neutral-900">&larr; Kembali ke daftar undangan</a>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-neutral-200 p-5">
        <p class="text-xs uppercase text-neutral-500">Hadir</p>
        <p class="mt-1 text-2xl font-semibold text-emerald-600">{{ $summary['yes'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-neutral-200 p-5">
        <p class="text-xs uppercase text-neutral-500">Tidak Hadir</p>
        <p class="mt-1 text-2xl font-semibold text-red-600">{{ $summary['no'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-neutral-200 p-5">
        <p class="text-xs uppercase text-neutral-500">Belum Pasti</p>
        <p class="mt-1 text-2xl font-semibold text-amber-600">{{ $summary['maybe'] }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-neutral-200 p-5">
        <p class="text-xs uppercase text-neutral-500">Total Tamu Hadir</p>
        <p class="mt-1 text-2xl font-semibold text-neutral-900">{{ $summary['guests'] }}</p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-neutral-200 shadow-sm overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-neutral-50 text-neutral-500 text-xs uppercase">
            <tr>
                <th class="px-6 py-3">Nama</th>
                <th class="px-6 py-3">Kehadiran</th>
                <th class="px-6 py-3">Jumlah</th>
                <th class="px-6 py-3">Pesan</th>
                <th class="px-6 py-3">Waktu</th>
                <th class="px-6 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-neutral-100">
            @forelse($rsvps as $rsvp)
                <tr>
                    <td class="px-6 py-3 font-medium">{{ $rsvp->name }}</td>
                    <td class="px-6 py-3">
                        <span class="text-xs px-2 py-1 rounded-full
                            @if($rsvp->attendance === 'yes') bg-emerald-50 text-emerald-700
                            @elseif($rsvp->attendance === 'no') bg-red-50 text-red-700
                            @else bg-amber-50 text-amber-700 @endif">
                            {{ ucfirst($rsvp->attendance) }}
                        </span>
                    </td>
                    <td class="px-6 py-3">{{ $rsvp->guest_count }}</td>
                    <td class="px-6 py-3 text-neutral-600 max-w-xs truncate">{{ $rsvp->message }}</td>
                    <td class="px-6 py-3 text-xs text-neutral-500">{{ $rsvp->created_at->diffForHumans() }}</td>
                    <td class="px-6 py-3 text-right">
                        <form method="POST" action="{{ route('customer.invitations.rsvps.destroy', [$invitation, $rsvp]) }}" onsubmit="return confirm('Hapus RSVP ini?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-6 py-12 text-center text-neutral-500">Belum ada RSVP masuk.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($rsvps->hasPages())
        <div class="p-4 border-t border-neutral-200">{{ $rsvps->links() }}</div>
    @endif
</div>
@endsection