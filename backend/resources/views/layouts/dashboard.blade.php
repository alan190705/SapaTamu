@extends('layouts.app')

@section('body')
<div class="min-h-screen flex bg-neutral-50">

    {{-- Sidebar --}}
    <aside class="w-64 bg-white border-r border-neutral-200 hidden md:flex flex-col">
        <div class="px-6 py-5 border-b border-neutral-200">
            <a href="{{ auth()->user()->isSuperAdmin() ? route('admin.dashboard') : route('customer.dashboard') }}" class="flex items-center gap-2">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-neutral-900 text-white text-sm font-bold">S</span>
                <span class="text-base font-semibold">{{ config('app.name') }}</span>
            </a>
            <p class="text-xs text-neutral-500 mt-2">{{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Customer' }}</p>
        </div>

        <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
            @if(auth()->user()->isSuperAdmin())
                <a href="{{ route('admin.dashboard') }}"
                   class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-neutral-900 text-white' : 'text-neutral-700 hover:bg-neutral-100' }}">
                    Dashboard
                </a>

                <a href="{{ route('admin.customers.index') }}"
                   class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.customers.*') ? 'bg-neutral-900 text-white' : 'text-neutral-700 hover:bg-neutral-100' }}">
                    Customers
                </a>

                <a href="{{ route('admin.packages.index') }}"
                   class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.packages.*') ? 'bg-neutral-900 text-white' : 'text-neutral-700 hover:bg-neutral-100' }}">
                    Packages
                </a>

                <a href="{{ route('admin.template-categories.index') }}"
                   class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.template-categories.*') ? 'bg-neutral-900 text-white' : 'text-neutral-700 hover:bg-neutral-100' }}">
                    Kategori Template
                </a>

                <a href="{{ route('admin.templates.index') }}"
                   class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.templates.*') ? 'bg-neutral-900 text-white' : 'text-neutral-700 hover:bg-neutral-100' }}">
                    Templates
                </a>

                <a href="{{ route('admin.payments.index') }}"
                   class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.payments.*') ? 'bg-neutral-900 text-white' : 'text-neutral-700 hover:bg-neutral-100' }}">
                    Payments
                </a>

                <a href="{{ route('admin.payment-methods.index') }}"
                   class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.payment-methods.*') ? 'bg-neutral-900 text-white' : 'text-neutral-700 hover:bg-neutral-100' }}">
                    Metode Pembayaran
                </a>

                <a href="{{ route('admin.settings.index') }}"
                   class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.settings.*') ? 'bg-neutral-900 text-white' : 'text-neutral-700 hover:bg-neutral-100' }}">
                    Pengaturan Website
                </a>

                <a href="{{ route('admin.reports.transactions') }}"
                   class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.reports.*') ? 'bg-neutral-900 text-white' : 'text-neutral-700 hover:bg-neutral-100' }}">
                    Laporan Transaksi
                </a>
            @else
                <a href="{{ route('customer.dashboard') }}"
                   class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('customer.dashboard') ? 'bg-neutral-900 text-white' : 'text-neutral-700 hover:bg-neutral-100' }}">
                    Dashboard
                </a>

                <a href="{{ route('customer.invitations.index') }}"
                   class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('customer.invitations.*') ? 'bg-neutral-900 text-white' : 'text-neutral-700 hover:bg-neutral-100' }}">
                    Undangan
                </a>

                <a href="{{ route('customer.subscriptions.index') }}"
                   class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs('customer.subscriptions.*') ? 'bg-neutral-900 text-white' : 'text-neutral-700 hover:bg-neutral-100' }}">
                    Paket &amp; Pembayaran
                </a>
            @endif
        </nav>

        <div class="p-4 border-t border-neutral-200">
            <div class="mb-3">
                <p class="text-sm font-medium text-neutral-900">{{ auth()->user()->name }}</p>
                <p class="text-xs text-neutral-500">{{ auth()->user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-sm px-3 py-2 rounded-lg bg-neutral-100 hover:bg-neutral-200 transition">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <main class="flex-1 p-6 md:p-10">
        <div class="mb-8">
            <h1 class="text-2xl font-semibold tracking-tight">@yield('title', 'Dashboard')</h1>
            <p class="text-sm text-neutral-500 mt-1">@yield('subtitle', '')</p>
        </div>

        @if(session('success'))
            <div class="mb-6 px-4 py-3 rounded-lg bg-emerald-50 text-emerald-700 text-sm">{{ session('success') }}</div>
        @endif
        @if(session('warning'))
            <div class="mb-6 px-4 py-3 rounded-lg bg-amber-50 text-amber-700 text-sm">{{ session('warning') }}</div>
        @endif

        @yield('content')
    </main>
</div>
@endsection