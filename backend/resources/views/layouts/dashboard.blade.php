@extends('layouts.app')

@section('body')
@php
    $isAdmin = auth()->user()->isSuperAdmin();

    $adminNav = [
        ['Dashboard', 'admin.dashboard', 'admin.dashboard', 'M3 12l9-8 9 8v8a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1z'],
        ['Customers', 'admin.customers.index', 'admin.customers.*', 'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2 M9 7a4 4 0 100 8 4 4 0 000-8z M23 21v-2a4 4 0 00-3-3.87'],
        ['Harga Undangan', 'admin.packages.index', 'admin.packages.*', 'M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z'],
        ['Kategori Template', 'admin.template-categories.index', 'admin.template-categories.*', 'M4 6h16 M4 12h16 M4 18h10'],
        ['Templates', 'admin.templates.index', 'admin.templates.*', 'M4 5h16v14H4z M4 9h16'],
        ['Payments', 'admin.payments.index', 'admin.payments.*', 'M3 7h18v10H3z M3 11h18'],
        ['Metode Pembayaran', 'admin.payment-methods.index', 'admin.payment-methods.*', 'M3 10h18 M7 15h4 M4 6h16a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V7a1 1 0 011-1z'],
        ['Pengaturan Website', 'admin.settings.index', 'admin.settings.*', 'M12 15a3 3 0 100-6 3 3 0 000 6z M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 01-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09a1.65 1.65 0 00-1-1.51 1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09a1.65 1.65 0 001.51-1 1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9c.26.6.85 1 1.51 1H21a2 2 0 010 4h-.09a1.65 1.65 0 00-1.51 1z'],
        ['Laporan Transaksi', 'admin.reports.transactions', 'admin.reports.*', 'M4 19h16 M7 16V9 M12 16V5 M17 16v-7'],
    ];

    $customerNav = [
        ['Dashboard', 'customer.dashboard', 'customer.dashboard', 'M3 12l9-8 9 8v8a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1z'],
        ['Undangan', 'customer.invitations.index', 'customer.invitations.*', 'M4 5h16v14H4z M4 9h16'],
        ['Checkout', 'customer.checkout.index', 'customer.checkout.*', 'M3 7h18v10H3z M3 11h18'],
    ];

    $navItems = $isAdmin ? $adminNav : $customerNav;
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    .dash-shell {
        --bg: #F6F3EC;
        --ink: #1D242B;
        --bronze: #9B6B38;
        --muted: #68645C;
        --line: #E6E0D4;
        font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        background:
            radial-gradient(640px circle at 92% 4%, rgba(155, 107, 56, 0.09), transparent 60%),
            var(--bg);
        color: var(--ink);
        -webkit-font-smoothing: antialiased;
    }
    .dash-shell .font-serif,
    .dash-shell .serif { font-family: 'Cormorant Garamond', Georgia, serif; }
    .dash-shell a:focus-visible,
    .dash-shell button:focus-visible { outline: 2px solid var(--bronze); outline-offset: 2px; }
</style>

<div class="dash-shell min-h-screen flex flex-col md:flex-row">

    {{-- Mobile Topbar --}}
    <header class="md:hidden sticky top-0 z-40 bg-[#F6F3EC]/92 backdrop-blur-md border-b border-[#E6E0D4] px-4 py-3 flex items-center justify-between">
        <a href="{{ $isAdmin ? route('admin.dashboard') : route('customer.dashboard') }}" class="flex items-center gap-2.5">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#1D242B] text-[#E8CFA6] font-serif text-base font-semibold">S</span>
            <span class="text-xs font-semibold uppercase tracking-[0.24em] text-[#1D242B]">{{ config('app.name') }}</span>
        </a>
        <button type="button" id="dash-nav-toggle" class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white border border-[#E6E0D4] text-[#1D242B]" aria-label="Buka menu" aria-expanded="false" aria-controls="dash-mobile-nav">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
    </header>

    <div id="dash-mobile-nav" hidden class="md:hidden border-b border-[#E6E0D4] bg-white/95 backdrop-blur px-4 py-3 space-y-1">
        @foreach($navItems as [$label, $routeName, $pattern, $icon])
            @php $active = request()->routeIs($pattern); @endphp
            <a href="{{ route($routeName) }}"
               class="flex items-center gap-2.5 px-3.5 py-2 rounded-full text-xs font-medium {{ $active ? 'bg-[#1D242B] text-white' : 'text-[#524E46] hover:bg-[#F6F3EC]' }}">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                <span>{{ $label }}</span>
            </a>
        @endforeach
        <form method="POST" action="{{ route('logout') }}" class="pt-2 border-t border-[#E6E0D4]">
            @csrf
            <button class="w-full text-left px-3.5 py-2 rounded-full text-xs font-medium text-red-600 hover:bg-red-50">Logout</button>
        </form>
    </div>

    {{-- Desktop Floating Frosted Sidebar --}}
    <aside class="hidden md:flex md:w-72 shrink-0 p-4 pr-0">
        <div class="w-full rounded-[28px] bg-white/90 backdrop-blur-md border border-[#E6E0D4] shadow-[0_20px_50px_-30px_rgba(29,36,43,0.18)] flex flex-col sticky top-4 max-h-[calc(100vh-2rem)]">
            <div class="px-6 py-5 border-b border-[#EFEAE0]">
                <a href="{{ $isAdmin ? route('admin.dashboard') : route('customer.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#1D242B] text-[#E8CFA6] font-serif text-lg font-semibold">S</span>
                    <span class="text-xs font-semibold uppercase tracking-[0.24em] text-[#1D242B]">{{ config('app.name') }}</span>
                </a>
                <span class="mt-3 inline-flex items-center rounded-full bg-[#F6F3EC] border border-[#E6E0D4] px-3 py-0.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-[#9B6B38]">
                    {{ $isAdmin ? 'Super Admin' : 'Customer' }}
                </span>
            </div>

            <nav class="flex-1 p-3.5 space-y-1 overflow-y-auto">
                @foreach($navItems as [$label, $routeName, $pattern, $icon])
                    @php $active = request()->routeIs($pattern); @endphp
                    <a href="{{ route($routeName) }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-full text-[13px] font-medium transition {{ $active ? 'bg-[#1D242B] text-white shadow-sm' : 'text-[#524E46] hover:bg-[#F6F3EC] hover:text-[#1D242B]' }}">
                        <svg class="h-4 w-4 shrink-0 {{ $active ? 'text-[#E8CFA6]' : 'text-[#9B6B38]' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="{{ $icon }}"/>
                        </svg>
                        <span class="truncate">{{ $label }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="p-3.5 border-t border-[#EFEAE0]">
                <div class="rounded-2xl bg-[#F6F3EC] border border-[#E6E0D4] p-3.5">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#1D242B] text-[#E8CFA6] font-serif text-base font-semibold">
                            {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-xs font-semibold text-[#1D242B]">{{ auth()->user()->name }}</p>
                            <p class="truncate text-[11px] text-[#68645C]">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full text-xs font-medium px-3 py-2 rounded-full bg-white border border-[#E6E0D4] text-[#1D242B] hover:border-[#1D242B] transition">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    {{-- Main Workspace --}}
    <main class="flex-1 min-w-0 p-5 sm:p-8 lg:p-10">
        <div class="mb-8 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <p class="text-[10px] font-semibold uppercase tracking-[0.26em] text-[#9B6B38]">
                    {{ $isAdmin ? 'Admin Console' : 'Workspace Undangan' }}
                </p>
                <h1 class="mt-1 font-serif text-3xl sm:text-4xl font-medium tracking-tight text-[#1D242B]">
                    @yield('title', 'Dashboard')
                </h1>
                @hasSection('subtitle')
                    <p class="text-sm text-[#68645C] mt-1">@yield('subtitle')</p>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('landing') }}" class="inline-flex items-center gap-1.5 rounded-full bg-white/90 border border-[#E6E0D4] px-4 py-2 text-xs font-medium text-[#1D242B] hover:border-[#1D242B] transition">
                    Lihat Landing
                </a>
                @if($isAdmin)
                    <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#1D242B] px-4 py-2 text-xs font-medium text-white hover:opacity-90 transition">
                        Cek Payments
                    </a>
                @else
                    <a href="{{ route('customer.invitations.create') }}" class="inline-flex items-center gap-1.5 rounded-full bg-[#1D242B] px-4 py-2 text-xs font-medium text-white hover:opacity-90 transition">
                        + Buat Undangan
                    </a>
                @endif
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 px-4 py-3 rounded-2xl bg-emerald-50/90 border border-emerald-200 text-emerald-800 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('warning'))
            <div class="mb-6 px-4 py-3 rounded-2xl bg-amber-50/90 border border-amber-200 text-amber-800 text-sm">
                {{ session('warning') }}
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script>
    (function () {
        const tg = document.getElementById('dash-nav-toggle');
        const nav = document.getElementById('dash-mobile-nav');
        tg?.addEventListener('click', () => {
            nav.hidden = !nav.hidden;
            tg.setAttribute('aria-expanded', String(!nav.hidden));
        });
    })();
</script>
@endsection
