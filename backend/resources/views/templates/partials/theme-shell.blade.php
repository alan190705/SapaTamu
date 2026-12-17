@php
    $primary = optional($invitation->settings)->primary_color ?: $theme['primary'];
    $secondary = optional($invitation->settings)->secondary_color ?: $theme['secondary'];
    $paper = $theme['paper'];
    $surface = $theme['surface'];
    $outerBg = $theme['outer_bg'];
    $ink = $theme['ink'];
    $muted = $theme['muted'];
    $line = $theme['line'];
    $coverBg = $theme['cover_bg'];
    $coverInk = $theme['cover_ink'];
    $isDark = $theme['is_dark'] ?? false;
    $coverVariant = $theme['cover_variant'] ?? 'arch';
    $ornament = $theme['ornament'] ?? 'minimal';
    $heroPhoto = $theme['hero_photo'] ?? null;

    $firstEvent = $invitation->events->first();
    $eventDate = $firstEvent?->event_at;
    $showCountdown = optional($invitation->settings)->show_countdown ?? true;
    $showGallery = optional($invitation->settings)->show_gallery ?? true;
    $showGift = optional($invitation->settings)->show_gift ?? true;
    $showRsvp = optional($invitation->settings)->show_rsvp ?? true;
    $showWishes = optional($invitation->settings)->show_wishes ?? true;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $invitation->title }} — Undangan Pernikahan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="{{ $theme['font_url'] }}" rel="stylesheet">
    <style>
        :root {
            --primary: {{ $primary }};
            --secondary: {{ $secondary }};
            --paper: {{ $paper }};
            --surface: {{ $surface }};
            --ink: {{ $ink }};
            --muted: {{ $muted }};
            --line: {{ $line }};
        }
        html { scroll-behavior: smooth; }
        body {
            font-family: {!! $theme['sans_font'] !!};
            color: var(--ink);
            background: {{ $outerBg }};
            -webkit-font-smoothing: antialiased;
        }
        body.locked { overflow: hidden; }
        body.locked #bottom-nav { display: none; }
        .serif { font-family: {!! $theme['serif_font'] !!}; }
        .bg-primary { background-color: var(--primary); }
        .text-primary { color: var(--primary); }
        .bg-secondary { background-color: var(--secondary); }
        .text-secondary { color: var(--secondary); }
        .border-secondary { border-color: var(--secondary); }
        .bg-paper { background-color: var(--paper); }
        .bg-surface { background-color: var(--surface); }
        .text-muted { color: var(--muted); }

        .label { font-family: {!! $theme['serif_font'] !!}; font-style: italic; font-size: 1.15rem; color: var(--secondary); }
        .section-title { font-family: {!! $theme['serif_font'] !!}; font-weight: 500; font-size: 2.35rem; line-height: 1.08; color: {{ $isDark ? '#F8FAFC' : 'var(--primary)' }}; }

        .arch { border-radius: 999px 999px 0 0; overflow: hidden; }
        .arch-frame { padding: 6px; border: 1px solid var(--secondary); border-radius: 999px 999px 0 0; }

        .field {
            width: 100%; padding: .78rem .95rem; font-size: .9rem;
            background: {{ $isDark ? 'rgba(255,255,255,0.06)' : '#ffffff' }};
            color: var(--ink);
            border: 1px solid var(--line); border-radius: .75rem;
            transition: border-color .2s, box-shadow .2s;
        }
        .field:focus { outline: none; border-color: var(--secondary); box-shadow: 0 0 0 3px color-mix(in srgb, var(--secondary) 24%, transparent); }

        .btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; border-radius: 999px; font-size: .85rem; font-weight: 500; transition: opacity .2s, transform .2s, background-color .2s; cursor: pointer; }
        .btn-solid { background: {{ $isDark ? 'var(--secondary)' : 'var(--primary)' }}; color: {{ $isDark ? '#111827' : '#ffffff' }}; padding: .85rem 1.85rem; }
        .btn-solid:hover { opacity: .92; }
        .btn-outline { border: 1px solid var(--secondary); color: var(--secondary); padding: .5rem 1.25rem; font-size: .8rem; }
        .btn-outline:hover { background: var(--secondary); color: {{ $isDark ? '#111827' : '#ffffff' }}; }

        .cover-in > * { opacity: 0; transform: translateY(14px); animation: rise .9s cubic-bezier(.2,.7,.2,1) forwards; }
        .cover-in > *:nth-child(2) { animation-delay: .12s; }
        .cover-in > *:nth-child(3) { animation-delay: .24s; }
        .cover-in > *:nth-child(4) { animation-delay: .36s; }
        .cover-in > *:nth-child(5) { animation-delay: .48s; }
        .cover-in > *:nth-child(6) { animation-delay: .60s; }
        @keyframes rise { to { opacity: 1; transform: none; } }

        .reveal { opacity: 0; transform: translateY(12px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.visible { opacity: 1; transform: none; }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .cover-in > *, .reveal { opacity: 1; transform: none; animation: none; transition: none; }
        }
    </style>
</head>
<body class="locked">

    @if($isPreview)
        <div class="fixed top-0 inset-x-0 z-[60] bg-amber-500 text-white text-center text-xs py-1.5 font-medium">
            Mode Preview — Tamu tidak akan melihat banner ini.
        </div>
    @endif

    <main class="max-w-xl mx-auto bg-paper min-h-screen shadow-2xl relative overflow-hidden">

        {{-- ============ COVER ============ --}}
        <section id="cover" class="relative min-h-screen flex items-center justify-center text-center px-8 py-16 overflow-hidden"
                 style="background: {{ $coverBg }}; color: {{ $coverInk }};">
            @if($heroPhoto)
                <img src="{{ $heroPhoto }}" alt="" class="absolute inset-0 h-full w-full object-cover {{ $coverVariant === 'editorial' ? 'opacity-35' : 'opacity-25' }}">
                <div class="absolute inset-0" style="background: {{ $coverVariant === 'editorial'
                    ? 'linear-gradient(180deg, rgba(246,243,236,0.92) 0%, rgba(246,243,236,0.72) 55%, rgba(246,243,236,0.94) 100%)'
                    : 'linear-gradient(180deg, rgba(0,0,0,0.45) 0%, rgba(0,0,0,0.65) 100%)' }};"></div>
            @endif

            {{-- Cover Frame Variant --}}
            @if($coverVariant === 'arch')
                <div class="absolute inset-4 border border-secondary/45 pointer-events-none" style="border-radius: 999px 999px 0 0;"></div>
                <div class="absolute inset-7 border border-secondary/20 pointer-events-none" style="border-radius: 999px 999px 0 0;"></div>
            @elseif($coverVariant === 'deco')
                <div class="absolute inset-4 border border-secondary/50 pointer-events-none"></div>
                <div class="absolute inset-6 border border-secondary/25 pointer-events-none"></div>
            @elseif($coverVariant === 'floral')
                <div class="absolute inset-4 rounded-[36px] border border-secondary/40 pointer-events-none"></div>
            @else
                <div class="absolute inset-5 rounded-[32px] border border-secondary/35 pointer-events-none"></div>
            @endif

            <div class="relative z-10 cover-in flex flex-col items-center max-w-sm">
                <p class="text-[11px] uppercase tracking-[0.28em]" style="color: {{ $secondary }};">Undangan Pernikahan</p>

                <div class="mt-4 text-secondary">
                    @include('templates.partials.ornament', ['type' => $ornament, 'class' => 'h-6 w-auto mx-auto'])
                </div>

                <div class="mt-6">
                    <h1 class="serif text-6xl sm:text-7xl font-medium leading-[0.95]">
                        {{ $invitation->couple->groom_nickname ?? $invitation->couple->groom_name ?? 'Mempelai' }}
                    </h1>
                    <p class="serif italic text-3xl text-secondary my-2.5">&amp;</p>
                    <h1 class="serif text-6xl sm:text-7xl font-medium leading-[0.95]">
                        {{ $invitation->couple->bride_nickname ?? $invitation->couple->bride_name ?? 'Mempelai' }}
                    </h1>
                </div>

                @if($eventDate)
                    <p class="mt-7 serif text-xl tracking-wide opacity-90">{{ $eventDate->translatedFormat('l, d F Y') }}</p>

                    @if($showCountdown)
                        <div id="countdown" class="mt-5 flex items-start justify-center gap-4" data-target="{{ $eventDate->toIso8601String() }}" aria-label="Hitung mundur menuju acara">
                            @foreach(['days' => 'Hari', 'hours' => 'Jam', 'minutes' => 'Menit', 'seconds' => 'Detik'] as $key => $lbl)
                                <div class="w-14 rounded-2xl py-2.5 px-1 border border-secondary/30" style="background: rgba(255,255,255,0.08);">
                                    <p class="serif text-2xl leading-none tabular-nums" data-{{ $key }}>0</p>
                                    <p class="mt-1 text-[10px] uppercase tracking-wider opacity-75">{{ $lbl }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                @endif

                @if($guestName)
                    <div class="mt-8 rounded-2xl border border-secondary/35 px-6 py-3.5" style="background: rgba(255,255,255,0.08);">
                        <p class="text-xs opacity-75">Kepada Yth. Bapak/Ibu/Saudara/i</p>
                        <p class="mt-1 serif text-2xl text-secondary font-medium">{{ $guestName }}</p>
                    </div>
                @endif

                <button type="button" id="open-invitation"
                        class="btn mt-9 px-9 py-3.5 shadow-lg hover:opacity-90"
                        style="background: {{ $coverVariant === 'editorial' ? $primary : $secondary }}; color: {{ $coverVariant === 'editorial' ? '#ffffff' : '#1D242B' }};">
                    Buka Undangan &rarr;
                </button>
            </div>
        </section>

        {{-- ============ AYAT / KUTIPAN ============ --}}
        <section class="px-8 py-20 text-center bg-surface">
            <div class="text-secondary mb-5">
                @include('templates.partials.ornament', ['type' => $ornament, 'class' => 'h-6 w-auto mx-auto'])
            </div>
            <blockquote class="serif italic text-xl sm:text-2xl leading-relaxed max-w-sm mx-auto" style="color: {{ $isDark ? '#F1F5F9' : $primary }};">
                &ldquo;{{ $invitation->settings->opening_verse ?? 'Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.' }}&rdquo;
            </blockquote>
            <p class="mt-5 text-xs uppercase tracking-[0.2em] text-secondary">{{ $invitation->settings->opening_verse_source ?? 'QS. Ar-Rum: 21' }}</p>
        </section>

        {{-- ============ MEMPELAI ============ --}}
        @if($invitation->couple)
        <section id="mempelai" class="px-6 py-20 text-center bg-paper">
            <p class="serif italic text-2xl" style="color: {{ $isDark ? '#F8FAFC' : $primary }};">
                {{ $invitation->settings->greeting ?? "Assalamu'alaikum Warahmatullahi Wabarakatuh" }}
            </p>
            <div class="my-5 text-secondary">
                @include('templates.partials.ornament', ['type' => $ornament, 'class' => 'h-5 w-auto mx-auto'])
            </div>
            <p class="text-[15px] leading-relaxed text-muted max-w-sm mx-auto">
                Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami.
            </p>

            <div class="mt-14 space-y-14">
                @foreach(['groom', 'bride'] as $who)
                    @php
                        $name = $invitation->couple->{$who.'_name'};
                        $photo = $invitation->couple->{$who.'_photo'};
                        $nick = $invitation->couple->{$who.'_nickname'};
                        $parents = $invitation->couple->{$who.'_parents'};
                        $ig = $invitation->couple->{$who.'_instagram'} ?? null;
                        $igHandle = $ig ? ltrim(basename(rtrim($ig, '/')), '@') : null;
                    @endphp
                    <div class="reveal">
                        <div class="arch-frame w-44 mx-auto">
                            <div class="arch aspect-[3/4] bg-surface">
                                @if($photo)
                                    <img src="{{ asset('storage/'.$photo) }}" alt="Foto {{ $name }}" loading="lazy" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center serif text-6xl text-secondary bg-surface">
                                        {{ mb_substr($name ?? '', 0, 1) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <h3 class="serif text-3xl mt-6" style="color: {{ $isDark ? '#F8FAFC' : $primary }};">{{ $name }}</h3>
                        @if($nick)<p class="serif italic text-lg text-secondary">{{ $nick }}</p>@endif
                        @if($parents)
                            <p class="mt-3 text-sm text-muted max-w-xs mx-auto leading-relaxed">{{ $who === 'groom' ? 'Putra' : 'Putri' }} dari {{ $parents }}</p>
                        @endif
                        @if($igHandle)
                            <a href="https://instagram.com/{{ $igHandle }}" target="_blank" rel="noopener" class="inline-block mt-3 text-xs uppercase tracking-wider text-secondary hover:underline">&#64;{{ $igHandle }}</a>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
        @endif

        {{-- ============ ACARA ============ --}}
        @if($invitation->events->isNotEmpty())
        <section id="acara" class="px-6 py-20 text-center" style="background: {{ $theme['events_bg'] ?? $primary }}; color: {{ $theme['events_ink'] ?? '#ffffff' }};">
            <p class="label">Rangkaian Acara</p>
            <h2 class="serif text-4xl font-medium mt-1">Waktu &amp; Tempat</h2>
            <div class="my-5 text-secondary">
                @include('templates.partials.ornament', ['type' => $ornament, 'class' => 'h-5 w-auto mx-auto'])
            </div>

            <div class="mt-10 max-w-sm mx-auto space-y-6">
                @foreach($invitation->events as $event)
                    @php
                        $start = $event->event_at?->copy()->utc();
                        $calUrl = $start
                            ? 'https://calendar.google.com/calendar/render?action=TEMPLATE'
                              .'&text='.urlencode($event->name.' — '.$invitation->title)
                              .'&dates='.$start->format('Ymd\THis\Z').'/'.$start->copy()->addHours(2)->format('Ymd\THis\Z')
                              .'&location='.urlencode(trim(($event->location_name ?? '').' '.($event->address ?? '')))
                            : null;
                    @endphp
                    <div class="reveal rounded-3xl p-7 border border-secondary/35" style="background: rgba(255,255,255,0.06);">
                        <h3 class="serif text-3xl">{{ $event->name }}</h3>

                        <p class="mt-4 opacity-75 text-xs uppercase tracking-widest">{{ $event->event_at?->translatedFormat('l') }}</p>
                        <p class="serif text-4xl text-secondary leading-tight mt-1">{{ $event->event_at?->translatedFormat('d F Y') }}</p>
                        <p class="mt-1 text-sm opacity-85">Pukul {{ $event->event_at?->format('H:i') }} WIB</p>

                        @if($event->location_name)
                            <p class="mt-5 font-medium">{{ $event->location_name }}</p>
                        @endif
                        @if($event->address)
                            <p class="mt-1 text-xs opacity-75 leading-relaxed">{{ $event->address }}</p>
                        @endif

                        <div class="mt-5 flex flex-wrap justify-center gap-2">
                            @if($event->maps_url)
                                <a href="{{ $event->maps_url }}" target="_blank" rel="noopener" class="btn btn-outline">Lihat lokasi</a>
                            @endif
                            @if($calUrl)
                                <a href="{{ $calUrl }}" target="_blank" rel="noopener" class="btn btn-outline">Simpan ke kalender</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
        @endif

        {{-- ============ LIVE STREAMING ============ --}}
        @if($invitation->settings->livestream_url ?? null)
        <section class="px-6 py-16 text-center bg-surface">
            <p class="label">Live Streaming</p>
            <h2 class="section-title mt-1">Hadir dari Jauh</h2>
            <div class="my-5 text-secondary">
                @include('templates.partials.ornament', ['type' => $ornament, 'class' => 'h-5 w-auto mx-auto'])
            </div>
            <p class="text-[15px] leading-relaxed text-muted max-w-sm mx-auto">
                {{ $invitation->settings->livestream_note ?? 'Acara akan disiarkan secara langsung. Silakan ikuti melalui tautan berikut.' }}
            </p>
            <a href="{{ $invitation->settings->livestream_url }}" target="_blank" rel="noopener" class="btn btn-solid mt-6">Buka Live Streaming</a>
        </section>
        @endif

        {{-- ============ LOVE STORY ============ --}}
        @if($invitation->stories->isNotEmpty())
        <section class="px-6 py-20 bg-paper">
            <div class="text-center">
                <p class="label">Love Story</p>
                <h2 class="section-title mt-1">Perjalanan Cinta Kami</h2>
                <div class="my-5 text-secondary">
                    @include('templates.partials.ornament', ['type' => $ornament, 'class' => 'h-5 w-auto mx-auto'])
                </div>
            </div>

            <ol class="mt-10 relative ml-3 border-l border-secondary/50 max-w-sm mx-auto">
                @foreach($invitation->stories as $story)
                    <li class="reveal relative pl-8 pb-10 last:pb-0">
                        <span class="absolute -left-[5px] top-2 w-[9px] h-[9px] rounded-full bg-secondary ring-4 ring-[var(--paper)]"></span>
                        <p class="text-xs text-secondary">{{ $story->story_date?->translatedFormat('d F Y') }}</p>
                        <h3 class="serif text-2xl mt-0.5" style="color: {{ $isDark ? '#F8FAFC' : $primary }};">{{ $story->title }}</h3>
                        <p class="mt-1.5 text-[15px] leading-relaxed text-muted">{{ $story->description }}</p>
                    </li>
                @endforeach
            </ol>
        </section>
        @endif

        {{-- ============ GALERI ============ --}}
        @if($showGallery && $invitation->galleries->isNotEmpty())
        <section class="px-5 py-20 bg-surface">
            <div class="text-center px-2">
                <p class="label">Galeri</p>
                <h2 class="section-title mt-1">Momen Bahagia</h2>
                <div class="my-5 text-secondary">
                    @include('templates.partials.ornament', ['type' => $ornament, 'class' => 'h-5 w-auto mx-auto'])
                </div>
            </div>

            <div class="mt-8 grid grid-cols-2 gap-2.5">
                @foreach($invitation->galleries as $g)
                    <button type="button"
                            data-src="{{ asset('storage/'.$g->file_path) }}"
                            data-caption="{{ $g->caption }}"
                            data-lightbox
                            aria-label="Perbesar foto{{ $g->caption ? ': '.$g->caption : '' }}"
                            class="reveal group relative block w-full overflow-hidden rounded-2xl bg-neutral-200 {{ $loop->first ? 'col-span-2 aspect-[16/10]' : 'aspect-square' }}">
                        <img src="{{ asset('storage/'.$g->file_path) }}" alt="{{ $g->caption }}" loading="lazy"
                             class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                        @if($g->caption)
                            <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/65 to-transparent text-white text-xs px-3 pt-6 pb-2 text-left truncate">{{ $g->caption }}</span>
                        @endif
                    </button>
                @endforeach
            </div>
        </section>
        @endif

        {{-- ============ REKENING HADIAH ============ --}}
        @if($showGift && $invitation->giftAccounts->isNotEmpty())
        <section id="gift" class="px-6 py-20 text-center bg-paper">
            <p class="label">Tanda Kasih</p>
            <h2 class="section-title mt-1">Wedding Gift</h2>
            <div class="my-5 text-secondary">
                @include('templates.partials.ornament', ['type' => $ornament, 'class' => 'h-5 w-auto mx-auto'])
            </div>
            <p class="text-[15px] leading-relaxed text-muted max-w-sm mx-auto">
                Kehadiran dan doa Bapak/Ibu/Saudara/i adalah hadiah terindah bagi kami. Jika ingin memberi tanda kasih, silakan gunakan informasi berikut.
            </p>

            <button type="button" id="gift-toggle" aria-expanded="false" aria-controls="gift-list" class="btn btn-solid mt-6">Tampilkan rekening</button>

            <div id="gift-list" class="hidden mt-8 space-y-4 max-w-sm mx-auto">
                @foreach($invitation->giftAccounts as $acc)
                    <div class="p-6 bg-surface border border-[var(--line)] rounded-2xl">
                        <p class="text-xs uppercase tracking-wider text-muted">{{ $acc->bank_name }}</p>
                        <p class="serif text-3xl mt-1 tracking-wide tabular-nums" style="color: {{ $isDark ? '#F8FAFC' : $primary }};">{{ $acc->account_number }}</p>
                        <p class="text-sm text-muted mt-1">a.n. {{ $acc->account_holder }}</p>
                        <button type="button" data-copy="{{ $acc->account_number }}" class="btn btn-outline mt-4">Salin nomor</button>
                    </div>
                @endforeach

                @if($invitation->settings->gift_address ?? null)
                    <div class="p-6 bg-surface border border-[var(--line)] rounded-2xl">
                        <p class="text-sm text-muted">Kirim hadiah ke alamat</p>
                        <p class="mt-2 text-[15px] leading-relaxed">{{ $invitation->settings->gift_address }}</p>
                    </div>
                @endif
            </div>
        </section>
        @endif

        {{-- ============ RSVP ============ --}}
        @if($showRsvp)
        <section id="rsvp" class="px-6 py-20 bg-surface">
            <div class="text-center">
                <p class="label">RSVP</p>
                <h2 class="section-title mt-1">Konfirmasi Kehadiran</h2>
                <div class="my-5 text-secondary">
                    @include('templates.partials.ornament', ['type' => $ornament, 'class' => 'h-5 w-auto mx-auto'])
                </div>
            </div>

            @if(session('success'))
                <div role="status" class="mt-6 max-w-md mx-auto px-4 py-3 rounded-xl bg-emerald-50 text-emerald-700 text-sm text-center">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('public.rsvp', $invitation->slug) }}" class="mt-8 max-w-md mx-auto space-y-5">
                @csrf
                @if($guest ?? null)
                    <input type="hidden" name="to" value="{{ $guest->token }}">
                @endif

                <div>
                    <label for="rsvp-name" class="block text-sm mb-1.5">Nama</label>
                    <input id="rsvp-name" type="text" name="name" value="{{ old('name', $guestName ?? '') }}" required class="field">
                </div>
                <div>
                    <label for="rsvp-phone" class="block text-sm mb-1.5">No. HP <span class="text-muted">(opsional)</span></label>
                    <input id="rsvp-phone" type="tel" name="phone" class="field">
                </div>

                <fieldset>
                    <legend class="block text-sm mb-1.5">Apakah Anda akan hadir?</legend>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach(['yes' => 'Hadir', 'maybe' => 'Belum pasti', 'no' => 'Tidak hadir'] as $val => $lbl)
                            <label class="cursor-pointer">
                                <input type="radio" name="attendance" value="{{ $val }}" class="peer sr-only" {{ old('attendance', 'yes') === $val ? 'checked' : '' }}>
                                <span class="block text-center text-sm py-2.5 rounded-xl border border-[var(--line)] bg-paper transition peer-checked:bg-primary peer-checked:text-white peer-checked:border-transparent">{{ $lbl }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div>
                    <label for="rsvp-count" class="block text-sm mb-1.5">Jumlah orang</label>
                    <input id="rsvp-count" type="number" name="guest_count" value="{{ old('guest_count', 1) }}" min="1" max="10" class="field">
                </div>
                <div>
                    <label for="rsvp-msg" class="block text-sm mb-1.5">Pesan <span class="text-muted">(opsional)</span></label>
                    <textarea id="rsvp-msg" name="message" rows="2" class="field">{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-solid w-full">Kirim konfirmasi</button>
            </form>
        </section>
        @endif

        {{-- ============ UCAPAN & DOA ============ --}}
        @if($showWishes)
        <section id="wishes" class="px-6 py-20 bg-paper">
            <div class="text-center">
                <p class="label">Ucapan &amp; Doa</p>
                <h2 class="section-title mt-1">Titipkan Doa Terbaik</h2>
                <div class="my-5 text-secondary">
                    @include('templates.partials.ornament', ['type' => $ornament, 'class' => 'h-5 w-auto mx-auto'])
                </div>
            </div>

            <form method="POST" action="{{ route('public.wishes', $invitation->slug) }}" class="mt-8 max-w-md mx-auto space-y-4">
                @csrf
                @if($guest ?? null)
                    <input type="hidden" name="to" value="{{ $guest->token }}">
                @endif
                <div>
                    <label for="wish-name" class="block text-sm mb-1.5">Nama</label>
                    <input id="wish-name" type="text" name="name" value="{{ old('name', $guestName ?? '') }}" required class="field">
                </div>
                <div>
                    <label for="wish-msg" class="block text-sm mb-1.5">Ucapan &amp; doa</label>
                    <textarea id="wish-msg" name="message" rows="3" required class="field"></textarea>
                </div>
                <button class="btn btn-solid w-full">Kirim ucapan</button>
            </form>

            <div class="mt-12 max-w-md mx-auto">
                @forelse($invitation->wishes as $wish)
                    <div class="reveal py-5 border-t border-[var(--line)] first:border-t-0">
                        <div class="flex items-baseline justify-between gap-3">
                            <p class="serif text-xl" style="color: {{ $isDark ? '#F8FAFC' : $primary }};">{{ $wish->name }}</p>
                            <p class="text-xs text-muted shrink-0">{{ $wish->created_at->diffForHumans() }}</p>
                        </div>
                        <p class="mt-1.5 text-[15px] leading-relaxed text-muted">{{ $wish->message }}</p>
                    </div>
                @empty
                    <p class="text-sm text-muted text-center">Belum ada ucapan. Jadilah yang pertama menulis doa.</p>
                @endforelse
            </div>
        </section>
        @endif

        {{-- ============ FOOTER ============ --}}
        <footer class="px-6 pt-14 pb-28 text-center" style="background: {{ $coverBg }}; color: {{ $coverInk }};">
            <p class="label">Terima kasih</p>
            <p class="mt-3 text-[15px] leading-relaxed opacity-80 max-w-sm mx-auto">
                Merupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir di hari bahagia kami. Terima kasih atas doa dan perhatian yang diberikan.
            </p>
            <p class="mt-4 serif text-4xl leading-tight">
                {{ $invitation->couple->groom_nickname ?? $invitation->couple->groom_name ?? 'Mempelai' }}
                <span class="italic text-secondary">&amp;</span>
                {{ $invitation->couple->bride_nickname ?? $invitation->couple->bride_name ?? 'Mempelai' }}
            </p>
            <p class="mt-8 text-xs opacity-60">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
        </footer>
    </main>

    {{-- NAVIGASI BAWAH --}}
    <nav id="bottom-nav" aria-label="Navigasi undangan"
         class="fixed bottom-4 left-1/2 -translate-x-1/2 z-40 flex items-center gap-1 px-2.5 py-1.5 rounded-full bg-primary/95 backdrop-blur text-white text-xs shadow-xl ring-1 ring-secondary/40">
        <a href="#cover" class="px-3 py-1.5 rounded-full hover:bg-white/10">Beranda</a>
        <a href="#mempelai" class="px-3 py-1.5 rounded-full hover:bg-white/10">Mempelai</a>
        @if($invitation->events->isNotEmpty())<a href="#acara" class="px-3 py-1.5 rounded-full hover:bg-white/10">Acara</a>@endif
        @if($showWishes)<a href="#wishes" class="px-3 py-1.5 rounded-full hover:bg-white/10">Doa</a>@endif
    </nav>

    {{-- TOMBOL MUSIK --}}
    @if($invitation->music && $invitation->music->is_active && $invitation->music->file_path)
        <audio id="bg-music" loop preload="none">
            <source src="{{ asset('storage/'.$invitation->music->file_path) }}" type="audio/mpeg">
        </audio>
        <button id="music-toggle" type="button" aria-label="Putar atau jeda musik" aria-pressed="false"
                class="fixed bottom-20 right-4 z-40 h-11 w-11 rounded-full bg-primary text-secondary shadow-lg ring-1 ring-secondary/50 flex items-center justify-center hover:opacity-90 transition">
            <svg id="icon-play" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
            <svg id="icon-pause" class="hidden" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>
        </button>
    @endif

    {{-- LIGHTBOX GALERI --}}
    <div id="lightbox" class="fixed inset-0 z-[70] hidden bg-black/90 items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Foto galeri">
        <button type="button" id="lightbox-close" class="absolute top-4 right-5 text-white text-4xl leading-none" aria-label="Tutup">&times;</button>
        <figure class="text-center">
            <img id="lightbox-img" src="" alt="" class="max-h-[80vh] max-w-full mx-auto rounded">
            <figcaption id="lightbox-caption" class="mt-3 text-sm text-white/80"></figcaption>
        </figure>
    </div>

    @include('templates.partials.scripts')
</body>
</html>
