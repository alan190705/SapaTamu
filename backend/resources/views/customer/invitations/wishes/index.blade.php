@extends('layouts.dashboard')

@section('title', 'Ucapan & Doa')
@section('subtitle', 'Kelola ucapan dan doa dari tamu undangan.')

@section('content')
<div class="mb-4">
    <a href="{{ route('customer.invitations.index') }}" class="text-sm text-neutral-600 hover:text-neutral-900">&larr; Kembali ke daftar undangan</a>
</div>

<div class="space-y-4">
    @forelse($wishes as $wish)
        <div class="bg-white rounded-2xl border border-neutral-200 p-5 shadow-sm">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="font-semibold text-neutral-900">{{ $wish->name }}</p>
                    <p class="text-xs text-neutral-400">{{ $wish->created_at->format('d M Y H:i') }}</p>
                </div>
                <span class="text-xs px-2 py-1 rounded-full {{ $wish->is_visible ? 'bg-emerald-50 text-emerald-700' : 'bg-neutral-100 text-neutral-500' }}">
                    {{ $wish->is_visible ? 'Tampil' : 'Disembunyikan' }}
                </span>
            </div>
            <p class="mt-3 text-sm text-neutral-700 italic">"{{ $wish->message }}"</p>
            <div class="mt-4 flex justify-end gap-2">
                <form method="POST" action="{{ route('customer.invitations.wishes.toggle', [$invitation, $wish]) }}">
                    @csrf @method('PATCH')
                    <button class="text-xs px-3 py-1.5 rounded-md bg-neutral-100 hover:bg-neutral-200">
                        {{ $wish->is_visible ? 'Sembunyikan' : 'Tampilkan' }}
                    </button>
                </form>
                <form method="POST" action="{{ route('customer.invitations.wishes.destroy', [$invitation, $wish]) }}" onsubmit="return confirm('Hapus ucapan ini?')">
                    @csrf @method('DELETE')
                    <button class="text-xs px-3 py-1.5 rounded-md text-red-600 hover:bg-red-50">Hapus</button>
                </form>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-neutral-200 p-12 text-center text-sm text-neutral-500">
            Belum ada ucapan yang masuk.
        </div>
    @endforelse
</div>

@if($wishes->hasPages())
    <div class="mt-4">{{ $wishes->links() }}</div>
@endif
@endsection