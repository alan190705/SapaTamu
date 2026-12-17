@extends('layouts.app')

@section('title', config('app.name').' – Undangan Pernikahan Digital')

@section('body')
@php
    $invitationPrice = 99000;
    $templates = collect();
    $templateCount = 6;
    $contactEmail = 'sapatamu@gmail.com';
    $contactPhone = '-';

    try {
        if (class_exists(\App\Models\SiteSetting::class)) {
            $invitationPrice = max(0, (int) \App\Models\SiteSetting::get('invitation_price', 99000));
            $contactEmail = \App\Models\SiteSetting::get('contact_email', 'sapatamu@gmail.com');
            $contactPhone = \App\Models\SiteSetting::get('contact_phone', '-');
        }

        $tplQuery = \App\Models\Template::where('is_active', true)->latest();
        if (method_exists(\App\Models\Template::class, 'category')) {
            $tplQuery->with('category');
        }
        $templates = $tplQuery->take(6)->get();
        $activeCount = \App\Models\Template::where('is_active', true)->count();
        if ($activeCount > 0) {
            $templateCount = $activeCount;
        }
    } catch (\Throwable) {
        // Fallback aman saat database belum dimigrasi
    }

    $featuredTemplate = $templates->first();
    $formattedPrice = $invitationPrice === 0 ? 'Gratis' : 'Rp '.number_format($invitationPrice, 0, ',', '.');
    $shortPrice = $invitationPrice === 0
        ? 'Gratis'
        : ($invitationPrice >= 1000 ? 'Rp '.number_format($invitationPrice / 1000, 0).'rb' : 'Rp '.$invitationPrice);

    $features = [
        ['Template Pilihan', 'Desain undangan editorial dengan tipografi serif yang berkelas dan responsif.', 'M4 5h16v14H4z M4 9h16'],
        ['Mempelai & Acara', 'Atur profil mempelai, jadwal akad & resepsi, peta lokasi, dan hitung mundur.', 'M12 21s-7-4.5-7-10a7 7 0 1114 0c0 5.5-7 10-7 10z M12 11a2 2 0 100-4 2 2 0 000 4'],
        ['Galeri & Musik', 'Unggah momen prewedding terbaik dan iringi undangan dengan musik latar.', 'M9 18V5l12-2v13 M9 18a3 3 0 11-6 0 3 3 0 016 0z'],
        ['Love Story', 'Rangkai kisah pertemuan hingga lamaran dalam linimasa yang hangat.', 'M12 21C7 17 3 13.5 3 9.5A4.5 4.5 0 0112 7a4.5 4.5 0 019 2.5c0 4-4 7.5-9 11.5z'],
        ['RSVP & Ucapan', 'Tamu mengonfirmasi kehadiran serta mengirim doa langsung di halaman undangan.', 'M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z'],
        ['Tamu & Statistik', 'Bagikan tautan personal per tamu dan pantau jumlah kunjungan secara real-time.', 'M4 19h16 M7 16V9 M12 16V5 M17 16v-7'],
    ];

    $tplPalettes = ['#1D242B', '#4A392B', '#2C3B38', '#3B2D38', '#2A3441', '#463A2B'];
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    html { scroll-behavior: smooth; }
    .lp {
        --bg: #F6F3EC;
        --ink: #1D242B;
        --bronze: #9B6B38;
        --muted: #68645C;
        --line: #E6E0D4;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        background: var(--bg);
        color: var(--ink);
        -webkit-font-smoothing: antialiased;
    }
    .lp .font-serif { font-family: 'Cormorant Garamond', Georgia, serif; }
    .lp a:focus-visible, .lp button:focus-visible { outline: 2px solid var(--bronze); outline-offset: 3px; }
    .lp section[id] { scroll-margin-top: 5.5rem; }
    .lp .glass-card {
        background: rgba(255, 255, 255, 0.90);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border: 1px solid rgba(255, 255, 255, 0.85);
        box-shadow: 0 24px 54px -28px rgba(29, 36, 43, 0.16);
    }
</style>

<div id="beranda" class="lp min-h-screen flex flex-col">

    {{-- ============ HERO + FLOATING NAVBAR ============ --}}
    <div class="relative overflow-hidden bg-[#F6F3EC]">
        {{-- Background Photo + Warm Ivory Gradient Fade --}}
        <div class="absolute inset-0 pointer-events-none" aria-hidden="true">
            <img src="{{ asset('images/hero-wedding.jpg') }}" alt="" class="h-full w-full object-cover object-center opacity-90">
            <div class="absolute inset-0" style="background: linear-gradient(96deg, #F6F3EC 0%, rgba(246,243,236,0.96) 34%, rgba(246,243,236,0.58) 58%, rgba(246,243,236,0.12) 100%);"></div>
            <div class="absolute inset-x-0 top-0 h-28" style="background: linear-gradient(180deg, rgba(246,243,236,0.88) 0%, transparent 100%);"></div>
            <div class="absolute inset-x-0 bottom-0 h-44" style="background: linear-gradient(0deg, #F6F3EC 6%, rgba(246,243,236,0.65) 55%, transparent 100%);"></div>
        </div>

        {{-- Floating Pill Navbar --}}
        <header class="relative z-30 max-w-7xl mx-auto px-4 sm:px-8 pt-5">
            <div class="flex items-center justify-between gap-4">
                {{-- Brand --}}
                <a href="{{ route('landing') }}" class="flex items-center gap-2.5 shrink-0">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#1D242B] text-[#E8CFA6] font-serif text-lg font-semibold shadow-sm">S</span>
                    <span class="text-xs font-semibold uppercase tracking-[0.26em] text-[#1D242B]">{{ config('app.name') }}</span>
                </a>

                {{-- Center Frosted Pill Nav --}}
                <nav class="hidden lg:flex items-center gap-1 rounded-full bg-white/85 backdrop-blur-md border border-[#E6E0D4] p-1.5 shadow-[0_12px_30px_-18px_rgba(29,36,43,0.25)]">
                    <a href="#beranda" class="px-4 py-1.5 rounded-full bg-[#1D242B] text-white text-xs font-medium">Beranda</a>
                    <a href="#fitur" class="px-4 py-1.5 rounded-full text-xs font-medium text-[#524E46] hover:text-[#1D242B] transition">Fitur</a>
                    <a href="#cara" class="px-4 py-1.5 rounded-full text-xs font-medium text-[#524E46] hover:text-[#1D242B] transition">Cara Kerja</a>
                    <a href="#template" class="px-4 py-1.5 rounded-full text-xs font-medium text-[#524E46] hover:text-[#1D242B] transition">Template</a>
                    <a href="#harga" class="px-4 py-1.5 rounded-full text-xs font-medium text-[#524E46] hover:text-[#1D242B] transition">Harga</a>
                    <a href="#kontak" class="px-4 py-1.5 rounded-full text-xs font-medium text-[#524E46] hover:text-[#1D242B] transition">Kontak</a>
                </nav>

                {{-- Right Actions --}}
                <div class="flex items-center gap-2.5">
                    <a href="#template" aria-label="Jelajahi Template"
                       class="hidden sm:inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/85 backdrop-blur-md border border-[#E6E0D4] text-[#1D242B] hover:bg-white transition shadow-sm">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>
                        </svg>
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-full bg-[#1D242B] text-white text-xs font-medium hover:opacity-90 transition shadow-sm">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex px-4 py-2 text-xs font-medium text-[#1D242B] hover:text-[#9B6B38] transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-full bg-[#1D242B] text-white text-xs font-medium hover:opacity-90 transition shadow-sm">
                            Buat Undangan
                        </a>
                    @endauth

                    <button type="button" id="nav-toggle" class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/85 border border-[#E6E0D4] text-[#1D242B]" aria-label="Buka menu" aria-expanded="false" aria-controls="mnav">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                    </button>
                </div>
            </div>

            <nav id="mnav" hidden class="lg:hidden mt-3 rounded-3xl bg-white/95 backdrop-blur-md border border-[#E6E0D4] p-4 text-sm text-[#1D242B] space-y-1 shadow-lg">
                <a href="#beranda" class="block px-3 py-2 rounded-xl bg-[#1D242B] text-white">Beranda</a>
                <a href="#fitur" class="block px-3 py-2 rounded-xl hover:bg-[#F6F3EC]">Fitur</a>
                <a href="#cara" class="block px-3 py-2 rounded-xl hover:bg-[#F6F3EC]">Cara Kerja</a>
                <a href="#template" class="block px-3 py-2 rounded-xl hover:bg-[#F6F3EC]">Template</a>
                <a href="#harga" class="block px-3 py-2 rounded-xl hover:bg-[#F6F3EC]">Harga</a>
                <a href="#kontak" class="block px-3 py-2 rounded-xl hover:bg-[#F6F3EC]">Kontak</a>
                @guest
                    <a href="{{ route('login') }}" class="block px-3 py-2 rounded-xl hover:bg-[#F6F3EC]">Masuk</a>
                @endguest
            </nav>
        </header>

        {{-- Hero Content --}}
        <div class="relative z-20 max-w-7xl mx-auto px-4 sm:px-8 pt-10 pb-12 md:pt-14">
            <div class="flex items-start justify-between gap-8">
                <div class="max-w-xl">
                    <p class="text-[10px] sm:text-[11px] font-medium uppercase tracking-[0.28em] text-[#68645C]">
                        PILIH &mdash; SESUAIKAN &mdash; BAGIKAN &mdash; ABADIKAN.
                    </p>

                    <h1 class="mt-4 font-serif text-5xl sm:text-6xl md:text-[4.25rem] font-medium leading-[1.02] tracking-tight text-[#1D242B]">
                        Undangan Pernikahan
                        <span class="block text-[#9B6B38]">Melampaui Biasa</span>
                    </h1>

                    <p class="mt-5 max-w-md text-[15px] leading-relaxed text-[#58534B]">
                        Ciptakan undangan digital bernuansa editorial untuk hari istimewa Anda. Pilih desain, lengkapi cerita &amp; galeri, lalu bagikan link personal ke setiap tamu.
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-4">
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2.5 rounded-full bg-[#1D242B] px-6 py-3 text-xs font-medium text-white shadow-[0_14px_30px_-14px_rgba(29,36,43,0.6)] hover:opacity-90 transition">
                            <span>Mulai Buat Undangan</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="#template" class="inline-flex items-center gap-2.5 text-xs font-medium text-[#1D242B] hover:text-[#9B6B38] transition">
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/90 border border-[#E6E0D4] shadow-sm">
                                <svg class="h-3.5 w-3.5 fill-current ml-0.5" viewBox="0 0 20 20" aria-hidden="true"><path d="M6.5 4.5l9 5.5-9 5.5V4.5z"/></svg>
                            </span>
                            <span>Lihat Koleksi Template</span>
                        </a>
                    </div>
                </div>

                {{-- Micro Right Caption --}}
                <div class="hidden md:block text-right text-[10px] font-medium uppercase tracking-[0.22em] text-[#524E46] leading-relaxed pt-2">
                    <p>UNDANGAN</p>
                    <p>DIGITAL</p>
                    <p>BERKUALITAS</p>
                    <p>ABADI</p>
                </div>
            </div>

            {{-- Floating Pill Action Bar --}}
            <div class="mt-10 md:mt-14 glass-card rounded-3xl md:rounded-full p-2.5 md:pl-7">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 items-center gap-3 md:gap-2">
                    <div class="flex items-center gap-3 px-2 py-1.5 lg:border-r border-[#E6E0D4]">
                        <svg class="h-4 w-4 text-[#68645C] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18"/></svg>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold text-[#1D242B]">Template</p>
                            <p class="text-xs text-[#68645C] truncate">{{ $templateCount }} Pilihan Desain</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 px-2 py-1.5 lg:border-r border-[#E6E0D4]">
                        <svg class="h-4 w-4 text-[#68645C] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><circle cx="7" cy="7" r="1"/></svg>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold text-[#1D242B]">Biaya Flat</p>
                            <p class="text-xs text-[#68645C] truncate">{{ $formattedPrice }} / undangan</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 px-2 py-1.5 lg:border-r border-[#E6E0D4]">
                        <svg class="h-4 w-4 text-[#68645C] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold text-[#1D242B]">Fitur Tamu</p>
                            <p class="text-xs text-[#68645C] truncate">RSVP, Ucapan &amp; Link Unik</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 px-2 py-1.5">
                        <svg class="h-4 w-4 text-[#68645C] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold text-[#1D242B]">Aktivasi</p>
                            <p class="text-xs text-[#68645C] truncate">Tanpa Langganan Bulanan</p>
                        </div>
                    </div>

                    <div class="sm:col-span-2 lg:col-span-1 flex justify-end">
                        <a href="{{ route('register') }}" class="w-full lg:w-auto inline-flex items-center justify-center gap-2 rounded-full bg-[#1D242B] px-6 py-3 text-xs font-medium text-white hover:opacity-90 transition">
                            <span>Buat Sekarang</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Bottom 3-Column Bento Showcase --}}
            <div class="mt-5 grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">
                {{-- Left Featured Card --}}
                <div class="lg:col-span-4 glass-card rounded-[26px] p-3.5 flex flex-col justify-between">
                    <div class="relative aspect-[16/9] overflow-hidden rounded-[18px]">
                        <img src="{{ asset('images/featured-wedding.jpg') }}" alt="Preview {{ $featuredTemplate->name ?? 'Emerald Garden' }}" class="h-full w-full object-cover">
                        <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-[10px] font-semibold uppercase tracking-wider text-[#1D242B]">Template Pilihan</span>
                        <span class="absolute right-3 top-3 inline-flex h-7 w-7 items-center justify-center rounded-full bg-white/90 text-[#9B6B38]">
                            <svg class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                        </span>
                    </div>

                    <div class="mt-3.5 px-1 flex items-end justify-between gap-3">
                        <div>
                            <h2 class="text-sm font-semibold text-[#1D242B]">{{ $featuredTemplate->name ?? 'Emerald Garden' }}</h2>
                            <p class="mt-0.5 text-[11px] text-[#68645C]">
                                <span class="text-[#C78D3F]">&#9733;</span> 4.9 &middot; Siap Kustomisasi
                            </p>
                            <p class="mt-1.5 text-xs text-[#68645C] line-clamp-2">Desain romantis bernuansa hangat untuk hari pernikahan yang tak terlupakan.</p>
                        </div>
                        <a href="#template" aria-label="Lihat Template" class="shrink-0 inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#E6E0D4] bg-white text-[#1D242B] hover:bg-[#1D242B] hover:text-white transition">
                            &rarr;
                        </a>
                    </div>
                </div>

                {{-- Center Stats + Testimonial Card --}}
                <div class="lg:col-span-5 glass-card rounded-[26px] p-5 flex flex-col justify-between">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-center pb-5 border-b border-[#E6E0D4]">
                        <div>
                            <svg class="mx-auto h-4 w-4 text-[#68645C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18"/></svg>
                            <p class="mt-2 text-lg font-semibold text-[#1D242B]">{{ $templateCount }}+</p>
                            <p class="text-[10px] text-[#68645C] leading-tight">Template<br>Eksklusif</p>
                        </div>
                        <div>
                            <svg class="mx-auto h-4 w-4 text-[#68645C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                            <p class="mt-2 text-lg font-semibold text-[#1D242B]">100%</p>
                            <p class="text-[10px] text-[#68645C] leading-tight">Kustomisasi<br>Lengkap</p>
                        </div>
                        <div>
                            <svg class="mx-auto h-4 w-4 text-[#68645C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
                            <p class="mt-2 text-lg font-semibold text-[#1D242B]">{{ $shortPrice }}</p>
                            <p class="text-[10px] text-[#68645C] leading-tight">Sekali Bayar<br>Per Undangan</p>
                        </div>
                        <div>
                            <svg class="mx-auto h-4 w-4 text-[#68645C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a15 15 0 010 18M12 3a15 15 0 000 18"/></svg>
                            <p class="mt-2 text-lg font-semibold text-[#1D242B]">24/7</p>
                            <p class="text-[10px] text-[#68645C] leading-tight">Akses Link<br>Tamu</p>
                        </div>
                    </div>

                    <div class="pt-4 flex flex-col sm:flex-row sm:items-center gap-4">
                        <div class="flex -space-x-2 shrink-0">
                            @foreach(['A', 'S', 'R'] as $idx => $init)
                                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full border-2 border-white text-xs font-semibold text-white {{ ['bg-[#1D242B]', 'bg-[#9B6B38]', 'bg-[#5E6D63]'][$idx] }}">
                                    {{ $init }}
                                </span>
                            @endforeach
                            <a href="{{ route('register') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-full border-2 border-white bg-[#F0ECE2] text-xs font-semibold text-[#1D242B]">+</a>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs italic text-[#524E46] leading-relaxed">
                                &ldquo;Tampilannya elegan dan mewah, tamu undangan langsung konfirmasi RSVP dengan mudah.&rdquo;
                            </p>
                            <p class="mt-1 text-[11px] font-medium text-[#1D242B]">
                                <span class="text-[#C78D3F]">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
                                &nbsp;Sari &amp; Andi &mdash; Jakarta
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Right Story Card --}}
                <a href="#cara" class="lg:col-span-3 relative overflow-hidden rounded-[26px] min-h-[190px] p-5 flex flex-col justify-between text-white group shadow-[0_24px_54px_-28px_rgba(29,36,43,0.28)]">
                    <img src="{{ asset('images/hero-wedding.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105">
                    <div class="absolute inset-0" style="background: linear-gradient(180deg, rgba(29,36,43,0.18) 0%, rgba(29,36,43,0.78) 100%);"></div>

                    <span class="relative inline-flex h-10 w-10 items-center justify-center rounded-full bg-white text-[#1D242B] shadow-md">
                        <svg class="h-3.5 w-3.5 fill-current ml-0.5" viewBox="0 0 20 20" aria-hidden="true"><path d="M6.5 4.5l9 5.5-9 5.5V4.5z"/></svg>
                    </span>

                    <div class="relative">
                        <h2 class="font-serif text-2xl font-medium leading-tight">Kisah Nyata.<br>Momen Abadi.</h2>
                        <p class="mt-1.5 text-[11px] text-white/80">Lihat 3 langkah membuat undangan Anda sendiri.</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    {{-- ============ FITUR ============ --}}
    <section id="fitur" class="py-20 px-4 sm:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-[#9B6B38]">Fitur Lengkap</p>
                    <h2 class="mt-2 font-serif text-4xl md:text-5xl font-medium text-[#1D242B]">Semua kebutuhan undangan digital</h2>
                </div>
                <p class="max-w-md text-sm text-[#68645C]">Kelola mempelai, jadwal acara, galeri, musik, rekening hadiah, hingga statistik kunjungan dalam satu tempat.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($features as [$title, $desc, $icon])
                    <div class="rounded-[24px] bg-white border border-[#E6E0D4] p-7 shadow-[0_14px_34px_-24px_rgba(29,36,43,0.16)] hover:-translate-y-0.5 transition">
                        <div class="h-11 w-11 rounded-full bg-[#F6F3EC] border border-[#E6E0D4] text-[#9B6B38] flex items-center justify-center">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg>
                        </div>
                        <h3 class="mt-5 font-serif text-2xl font-medium text-[#1D242B]">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#68645C]">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ CARA KERJA ============ --}}
    <section id="cara" class="py-16 px-4 sm:px-8">
        <div class="max-w-7xl mx-auto rounded-[32px] bg-white border border-[#E6E0D4] p-8 md:p-14 shadow-[0_20px_50px_-30px_rgba(29,36,43,0.14)]">
            <div class="text-center max-w-xl mx-auto">
                <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-[#9B6B38]">Cara Kerja</p>
                <h2 class="mt-2 font-serif text-4xl md:text-5xl font-medium text-[#1D242B]">Tiga langkah sederhana</h2>
            </div>

            <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach([
                    ['01', 'Buat Undangan & Pilih Template', 'Daftar akun, pilih template favorit, lalu simpan sebagai draft undangan Anda.'],
                    ['02', 'Lengkapi Data & Pembayaran', 'Isi data mempelai, acara, galeri, serta selesaikan pembayaran satu kali per undangan.'],
                    ['03', 'Publikasikan & Bagikan Link', 'Setelah diverifikasi, publikasikan undangan dan kirim link personal ke tamu Anda.'],
                ] as [$num, $title, $desc])
                    <div class="rounded-[22px] bg-[#F6F3EC] border border-[#E6E0D4] p-7">
                        <span class="inline-flex h-9 px-3.5 items-center justify-center rounded-full bg-[#1D242B] text-[#E8CFA6] text-xs font-semibold tracking-wider">{{ $num }}</span>
                        <h3 class="mt-5 font-serif text-2xl font-medium text-[#1D242B]">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#68645C]">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ TEMPLATE ============ --}}
    <section id="template" class="py-20 px-4 sm:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-[#9B6B38]">Koleksi Template</p>
                    <h2 class="mt-2 font-serif text-4xl md:text-5xl font-medium text-[#1D242B]">Pilih desain yang sesuai kisah Anda</h2>
                </div>
                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-full border border-[#D8D0C1] bg-white px-5 py-2.5 text-xs font-medium text-[#1D242B] hover:border-[#1D242B] transition self-start md:self-auto">
                    Mulai Buat Undangan &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($templates as $i => $tpl)
                    <article class="group rounded-[26px] bg-white border border-[#E6E0D4] p-4 shadow-[0_16px_40px_-26px_rgba(29,36,43,0.18)] flex flex-col">
                        <div class="relative aspect-[4/5] overflow-hidden rounded-[18px]">
                            <x-template-preview-card :template="$tpl" />
                        </div>

                        <div class="mt-4 px-1 flex items-center justify-between gap-3">
                            <div>
                                <h3 class="font-serif text-2xl font-medium text-[#1D242B]">{{ $tpl->name }}</h3>
                                <p class="text-xs text-[#68645C] line-clamp-1">{{ $tpl->description ?: 'Siap disesuaikan untuk acara Anda.' }}</p>
                            </div>
                            <a href="{{ route('register') }}" class="shrink-0 rounded-full bg-[#1D242B] px-4 py-2 text-xs font-medium text-white hover:opacity-90 transition">
                                Pakai
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="col-span-full text-center text-sm text-[#68645C]">Belum ada template tersedia.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ============ HARGA TRANSPARAN & FITUR GRATIS ============ --}}
    <section id="harga" class="pb-20 px-4 sm:px-8">
        <div class="max-w-5xl mx-auto rounded-[32px] bg-white border border-[#E6E0D4] p-8 md:p-12 shadow-[0_24px_54px_-30px_rgba(29,36,43,0.16)]">
            <div class="grid md:grid-cols-5 gap-8 items-center">
                <div class="md:col-span-3 space-y-4">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-[#9B6B38]">Harga Transparan</p>
                    <h2 class="font-serif text-4xl font-medium text-[#1D242B] leading-tight">
                        Satu harga flat per undangan, semua fitur terbuka
                    </h2>
                    <p class="text-sm leading-relaxed text-[#68645C]">
                        Tidak ada paket berlangganan yang membatasi fitur. Cukup bayar satu kali setiap kali Anda membuat dan mempublikasikan undangan.
                    </p>
                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-2 text-xs font-medium text-[#1D242B]">
                        <li>&#10003; Semua template tersedia</li>
                        <li>&#10003; Tamu &amp; link personal</li>
                        <li>&#10003; Galeri foto &amp; musik latar</li>
                        <li>&#10003; RSVP, ucapan &amp; statistik</li>
                    </ul>
                </div>

                <div class="md:col-span-2 rounded-[24px] bg-[#F6F3EC] border border-[#E6E0D4] p-7 text-center">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-[#9B6B38]">Biaya Per Undangan</p>
                    <p class="mt-3 font-serif text-5xl font-semibold text-[#1D242B]">{{ $formattedPrice }}</p>
                    <p class="mt-1.5 text-xs text-[#68645C]">Sekali bayar &middot; Tanpa langganan</p>
                    <a href="{{ route('register') }}" class="mt-6 block w-full rounded-full bg-[#1D242B] px-6 py-3 text-xs font-medium text-white hover:opacity-90 transition">
                        Buat Undangan Sekarang
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ CTA ============ --}}
    <section class="px-4 sm:px-8 pb-20">
        <div class="max-w-7xl mx-auto relative overflow-hidden rounded-[32px] bg-[#1D242B] px-6 py-16 md:py-20 text-center text-white">
            <div class="absolute inset-0 pointer-events-none opacity-20" style="background: radial-gradient(circle at 50% 0%, #E8CFA6, transparent 65%);"></div>
            <div class="relative max-w-2xl mx-auto">
                <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-[#E8CFA6]">Siap Memulai?</p>
                <h2 class="mt-3 font-serif text-4xl md:text-6xl font-medium leading-tight">
                    Wujudkan undangan digital impian Anda hari ini
                </h2>
                <p class="mt-4 text-sm text-white/70">Daftar gratis, buat draft undangan, pilih template terbaik, dan bagikan ke tamu undangan.</p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('register') }}" class="rounded-full bg-[#E8CFA6] px-7 py-3 text-xs font-semibold text-[#1D242B] hover:opacity-95 transition">
                        Daftar Sekarang &rarr;
                    </a>
                    <a href="{{ route('login') }}" class="rounded-full border border-white/25 px-7 py-3 text-xs font-medium text-white hover:bg-white/10 transition">
                        Masuk ke Akun
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ FOOTER ============ --}}
    <footer id="kontak" class="mt-auto border-t border-[#E6E0D4] bg-white/75">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 py-12 grid md:grid-cols-3 gap-8 text-sm">
            <div>
                <div class="flex items-center gap-2.5">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#1D242B] text-[#E8CFA6] font-serif font-semibold">S</span>
                    <span class="text-xs font-semibold uppercase tracking-[0.24em] text-[#1D242B]">{{ config('app.name') }}</span>
                </div>
                <p class="mt-3 text-xs leading-relaxed text-[#68645C] max-w-xs">
                    Platform undangan pernikahan digital yang personal, elegan, dan mudah dibagikan.
                </p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#1D242B]">Navigasi</p>
                <ul class="mt-3 space-y-2 text-xs text-[#68645C]">
                    <li><a href="#beranda" class="hover:text-[#1D242B]">Beranda</a></li>
                    <li><a href="#fitur" class="hover:text-[#1D242B]">Fitur</a></li>
                    <li><a href="#cara" class="hover:text-[#1D242B]">Cara Kerja</a></li>
                    <li><a href="#template" class="hover:text-[#1D242B]">Template</a></li>
                    <li><a href="#harga" class="hover:text-[#1D242B]">Harga</a></li>
                </ul>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#1D242B]">Kontak</p>
                <ul class="mt-3 space-y-2 text-xs text-[#68645C]">
                    <li>{{ $contactEmail }}</li>
                    <li>{{ $contactPhone }}</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-[#E6E0D4]">
            <div class="max-w-7xl mx-auto px-4 sm:px-8 py-4 text-center text-[11px] text-[#68645C]">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </div>
        </div>
    </footer>
</div>

<script>
    (function () {
        const tg = document.getElementById('nav-toggle');
        const mn = document.getElementById('mnav');
        tg?.addEventListener('click', () => {
            mn.hidden = !mn.hidden;
            tg.setAttribute('aria-expanded', String(!mn.hidden));
        });
        mn?.addEventListener('click', (e) => {
            if (e.target.closest('a')) {
                mn.hidden = true;
                tg.setAttribute('aria-expanded', 'false');
            }
        });
    })();
</script>
@endsection
