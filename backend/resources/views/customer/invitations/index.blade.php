@extends('layouts.dashboard')

@section('title', 'Undangan Saya')
@section('subtitle', 'Kelola undangan pernikahan digital Anda.')

@section('content')
@php
    $statusMap = [
        'published' => ['Dipublikasikan', 'bg-emerald-50 text-emerald-700', 'bg-emerald-500'],
        'draft'     => ['Draft', 'bg-neutral-100 text-neutral-600', 'bg-neutral-400'],
    ];

    // [label, nama route setelah "customer.invitations.", path ikon]; null = garis pemisah
    $menu = [
        ['Mempelai',  'couple.edit',      'M12 21C7 17 3 13.5 3 9.5A4.5 4.5 0 0112 7a4.5 4.5 0 019 2.5c0 4-4 7.5-9 11.5z'],
        ['Acara',     'events.index',     'M8 3v3 M16 3v3 M4 8h16 M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z'],
        ['Cerita',    'stories.index',    'M5 4h14v16H5z M9 8h6 M9 12h6'],
        ['Galeri',    'galleries.index',  'M4 5h16v14H4z M4 15l4-4 4 4 3-3 5 5'],
        ['Musik',     'music.edit',       'M9 18V5l12-2v13 M9 18a3 3 0 11-6 0 3 3 0 016 0z'],
        ['Hadiah',    'gifts.index',      'M4 11h16v9H4z M3 7h18v4H3z M12 7v13'],
        ['Tampilan',  'settings.edit',    'M4 7h10 M18 7h2 M4 17h2 M10 17h10 M14 5v4 M6 15v4'],
        ['Tamu',      'guests.index',     'M16 19v-1a4 4 0 00-4-4H8a4 4 0 00-4 4v1 M10 11a3 3 0 100-6 3 3 0 000 6 M20 19v-1a3 3 0 00-2-2.8 M16 5.2a3 3 0 010 5.6'],
        null,
        ['RSVP',      'rsvps.index',      'M21 12a9 9 0 11-18 0 9 9 0 0118 0z M8 12l3 3 5-6'],
        ['Ucapan',    'wishes.index',     'M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z'],
        ['Statistik', 'statistics.index', 'M4 19h16 M7 16V9 M12 16V5 M17 16v-7'],
        ['Domain',    'domains.index',    'M12 21a9 9 0 100-18 9 9 0 000 18z M3 12h18 M12 3c3 3 3 15 0 18 M12 3c-3 3-3 15 0 18'],
    ];
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400;1,500&display=swap" rel="stylesheet">
<style>
    .db { --green: #2b3a33; --gold: #b08d57; --line: #e4e1da; --muted: #6f6d67; }
    .db .serif { font-family: 'Cormorant Garamond', Georgia, serif; }
    .db .ib { display: inline-flex; align-items: center; justify-content: center; gap: .4rem; padding: .5rem 1rem; border-radius: 999px; font-size: .8rem; font-weight: 500; transition: opacity .2s, background-color .2s, border-color .2s; cursor: pointer; }
    .db .ib-green { background: var(--green); color: #fff; }
    .db .ib-green:hover { opacity: .9; }
    .db .ib-gold { background: var(--gold); color: var(--green); }
    .db .ib-gold:hover { opacity: .9; }
    .db .ib-line { border: 1px solid var(--line); background: #fff; color: var(--green); }
    .db .ib-line:hover { border-color: var(--green); }
    .db a:focus-visible, .db button:focus-visible { outline: 2px solid var(--gold); outline-offset: 2px; }
    .db .menu-item { display: flex; align-items: center; gap: .65rem; width: 100%; text-align: left; padding: .5rem .95rem; font-size: .85rem; color: #3a3a37; transition: background-color .15s, color .15s; }
    .db .menu-item svg { width: 1rem; height: 1rem; flex-shrink: 0; color: var(--gold); transition: color .15s; }
    .db .menu-item:hover { background: #f7f6f3; color: var(--green); }
    .db .menu-item:hover svg { color: var(--green); }
    .db .menu-item.danger, .db .menu-item.danger svg { color: #dc2626; }
    .db .menu-item.danger:hover { background: #fef2f2; }
</style>

<div class="db">

    {{-- Header --}}
    <div class="mb-6 flex items-center justify-between gap-4">
        <p class="text-sm text-[var(--muted)]">{{ $invitations->total() }} undangan</p>
        <a href="{{ route('customer.invitations.create') }}" class="ib ib-green">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M10 4v12M4 10h12"/></svg>
            Buat undangan
        </a>
    </div>

    @if($errors->any())
        <div role="alert" class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
    @endif

    {{-- Daftar undangan --}}
    @if($invitations->count())
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach($invitations as $inv)
                @php
                    [$statusLabel, $statusClass, $statusDot] = $statusMap[$inv->status] ?? [ucfirst($inv->status), 'bg-neutral-100 text-neutral-600', 'bg-neutral-400'];
                    $title = $inv->title ?: 'Undangan #'.$inv->id;
                    $isPaid = $price === 0 || $inv->payments->contains('status', 'verified');
                    $pendingPay = $inv->payments->where('status', 'pending')->sortByDesc('id')->first();
                    $rejectedPay = $inv->payments->where('status', 'rejected')->sortByDesc('id')->first();

                    if ($isPaid) {
                        $payLabel = ['Lunas', 'text-emerald-700'];
                    } elseif ($pendingPay) {
                        $payLabel = ['Menunggu Verifikasi', 'text-amber-700'];
                    } elseif ($rejectedPay) {
                        $payLabel = ['Ditolak', 'text-red-600'];
                    } else {
                        $payLabel = ['Belum Bayar', 'text-[var(--muted)]'];
                    }
                @endphp

                <article class="flex flex-col rounded-2xl border border-[var(--line)] bg-white p-6">
                    <div class="flex items-start justify-between gap-3">
                        <span class="serif flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-[var(--gold)]/50 text-2xl text-[var(--gold)]">{{ mb_strtoupper(mb_substr($title, 0, 1)) }}</span>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs {{ $statusClass }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $statusDot }}"></span>{{ $statusLabel }}
                        </span>
                    </div>

                    <h3 class="serif mt-4 truncate text-3xl font-medium text-[var(--green)]" title="{{ $title }}">{{ $title }}</h3>
                    <p class="mt-0.5 truncate text-sm text-[var(--muted)]">/{{ $inv->slug }}</p>

                    <dl class="mt-4 space-y-1.5 border-t border-[var(--line)] pt-4 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-[var(--muted)]">Template</dt>
                            <dd class="truncate text-[var(--green)]">{{ $inv->template->name ?? '-' }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-[var(--muted)]">Pembayaran</dt>
                            <dd class="font-medium {{ $payLabel[1] }}">{{ $payLabel[0] }}</dd>
                        </div>
                    </dl>

                    {{-- Aksi --}}
                    <div class="mt-5 flex flex-wrap items-center gap-2">
                        @if($inv->status === 'published')
                            <a href="{{ route('public.invitation', $inv->slug) }}" target="_blank" rel="noopener" class="ib ib-green">Buka publik</a>
                        @elseif($isPaid)
                            <form method="POST" action="{{ route('customer.invitations.publish', $inv) }}">
                                @csrf
                                <button type="submit" class="ib ib-green">Publikasikan</button>
                            </form>
                        @elseif($pendingPay)
                            <a href="{{ route('customer.checkout.show', $pendingPay) }}" class="ib ib-gold">Lihat Pembayaran</a>
                        @else
                            <a href="{{ route('customer.checkout.index', ['invitation' => $inv->id]) }}" class="ib ib-gold">Bayar Sekarang</a>
                        @endif

                        <a href="{{ route('customer.invitations.preview', $inv) }}" target="_blank" rel="noopener" class="ib ib-line">Preview</a>
                        <a href="{{ route('customer.invitations.edit', $inv) }}" class="ib ib-line">Edit</a>

                        {{-- Menu kelola --}}
                        <div class="relative ml-auto" data-menu>
                            <button type="button" data-menu-btn aria-expanded="false" aria-haspopup="true" class="ib ib-line">
                                Kelola
                                <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M5.5 7.5l4.5 5 4.5-5z"/></svg>
                            </button>

                            <div data-menu-panel hidden class="absolute right-0 z-30 mt-2 w-52 rounded-xl border border-[var(--line)] bg-white py-1.5 shadow-xl">
                                @foreach($menu as $item)
                                    @if($item === null)
                                        <div class="my-1.5 h-px bg-[var(--line)]"></div>
                                    @else
                                        <a href="{{ route('customer.invitations.'.$item[1], $inv) }}" class="menu-item">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $item[2] }}"/></svg>
                                            {{ $item[0] }}
                                        </a>
                                    @endif
                                @endforeach

                                <div class="my-1.5 h-px bg-[var(--line)]"></div>
                                <form method="POST" action="{{ route('customer.invitations.destroy', $inv) }}" onsubmit="return confirm('Hapus undangan ini? Tindakan ini tidak bisa dibatalkan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="menu-item danger"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16 M10 11v6 M14 11v6 M6 7l1 13h10l1-13 M9 7V4h6v3"/></svg>Hapus undangan</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if($invitations->hasPages())
            <div class="mt-6">{{ $invitations->links() }}</div>
        @endif
    @else
        <div class="rounded-2xl border border-dashed border-[var(--gold)]/60 bg-white px-6 py-16 text-center">
            <p class="serif text-4xl text-[var(--green)]">Belum ada undangan</p>
            <p class="mt-2 text-sm text-[var(--muted)]">Mulai dengan membuat undangan pernikahan digital pertama Anda.</p>
            <a href="{{ route('customer.invitations.create') }}" class="ib ib-green mt-6 !px-6 !py-2.5 !text-sm">Buat undangan</a>
        </div>
    @endif
</div>
<script>
    (function () {
        const menus = document.querySelectorAll('[data-menu]');
        const close = (m) => {
            m.querySelector('[data-menu-panel]').hidden = true;
            m.querySelector('[data-menu-btn]').setAttribute('aria-expanded', 'false');
        };
        menus.forEach((m) => {
            const btn = m.querySelector('[data-menu-btn]');
            const panel = m.querySelector('[data-menu-panel]');
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const willOpen = panel.hidden;
                menus.forEach(close);
                if (!willOpen) return;
                panel.hidden = false;
                btn.setAttribute('aria-expanded', 'true');
                panel.classList.remove('bottom-full', 'mb-2');
                panel.classList.add('mt-2');
                const r = panel.getBoundingClientRect();
                if (r.bottom > window.innerHeight - 8 && btn.getBoundingClientRect().top > r.height + 16) {
                    panel.classList.remove('mt-2');
                    panel.classList.add('bottom-full', 'mb-2');
                }
            });
        });
        document.addEventListener('click', (e) => menus.forEach((m) => { if (!m.contains(e.target)) close(m); }));
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') menus.forEach(close); });
    })();
</script>
@endsection
