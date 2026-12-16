@extends('layouts.dashboard')

@section('title', 'Daftar Tamu')
@section('subtitle', 'Kelola tamu undangan dan link personal.')

@section('content')
<div class="mb-4">
    <a href="{{ route('customer.invitations.index') }}" class="text-sm text-neutral-600 hover:text-neutral-900">&larr; Kembali ke daftar undangan</a>
</div>

@if($errors->any())
    <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 text-red-700 text-sm">{{ $errors->first() }}</div>
@endif

{{-- Form Tambah Tamu --}}
<div class="bg-white rounded-2xl border border-neutral-200 p-6 shadow-sm mb-6">
    <h2 class="text-sm font-semibold text-neutral-900 mb-4">Tambah Tamu Baru</h2>
    <form method="POST" action="{{ route('customer.invitations.guests.store', $invitation) }}" class="space-y-4">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1.5">Nama Tamu</label>
                <input type="text" name="name" required placeholder="Budi Santoso"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1.5">No. HP (opsional)</label>
                <input type="text" name="phone" placeholder="0812..."
                    class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1.5">Email (opsional)</label>
                <input type="email" name="email" placeholder="budi@email.com"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1.5">Maks. Orang</label>
                <input type="number" name="max_people" value="1" min="1" max="10"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">Catatan (opsional)</label>
            <input type="text" name="notes" placeholder="Keluarga / teman kantor"
                class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm">
        </div>
        <button class="px-5 py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium">Tambah Tamu</button>
    </form>
</div>

{{-- Daftar Tamu --}}
<div class="bg-white rounded-2xl border border-neutral-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-neutral-50 text-neutral-500 text-xs uppercase">
                <tr>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3">Kontak</th>
                    <th class="px-6 py-3">Maks</th>
                    <th class="px-6 py-3">Link Personal</th>
                    <th class="px-6 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-100">
                @forelse($guests as $guest)
                    <tr class="hover:bg-neutral-50">
                        <td class="px-6 py-4">
                            <p class="font-medium text-neutral-900">{{ $guest->name }}</p>
                            @if($guest->notes)
                                <p class="text-xs text-neutral-500">{{ $guest->notes }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-neutral-600">
                            {{ $guest->phone ?: '-' }}
                            <br>
                            <span class="text-xs text-neutral-500">{{ $guest->email ?: '' }}</span>
                        </td>
                        <td class="px-6 py-4">{{ $guest->max_people }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ url('/i/'.$invitation->slug.'?to='.$guest->token) }}" target="_blank"
                               class="text-xs text-blue-600 hover:underline break-all">
                                /i/{{ $invitation->slug }}?to={{ $guest->token }}
                            </a>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <form method="POST" action="{{ route('customer.invitations.guests.destroy', [$invitation, $guest]) }}"
                                  onsubmit="return confirm('Hapus tamu ini?')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-neutral-500">Belum ada tamu. Tambahkan di atas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($guests->hasPages())
        <div class="p-4 border-t border-neutral-200">{{ $guests->links() }}</div>
    @endif
</div>
@endsection