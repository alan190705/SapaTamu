@extends('layouts.app')

@section('title', config('app.name').' – Undangan Pernikahan Digital')

@section('body')
<div class="min-h-screen flex flex-col bg-neutral-50">

    {{-- Navbar --}}
    <header class="sticky top-0 z-30 bg-white/80 backdrop-blur border-b border-neutral-200">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('landing') }}" class="flex items-center gap-2">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-neutral-900 text-white text-sm font-bold">S</span>
                <span class="text-lg font-semibold tracking-tight">{{ config('app.name') }}</span>
            </a>
            <nav class="flex items-center gap-2 text-sm">
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-md text-neutral-700 hover:bg-neutral-100">Masuk</a>
                <a href="{{ route('register') }}" class="px-4 py-2 rounded-md bg-neutral-900 text-white hover:bg-neutral-800">Daftar</a>
            </nav>
        </div>
    </header>

    {{-- Hero --}}
    <section class="flex-1">
        <div class="max-w-6xl mx-auto px-6 pt-20 pb-24 text-center">
            <span class="inline-flex items-center gap-2 rounded-full bg-neutral-100 px-3 py-1 text-xs font-medium text-neutral-600">
                ✨ Platform Undangan Pernikahan Digital
            </span>
            <h1 class="mt-6 text-4xl md:text-6xl font-semibold tracking-tight text-neutral-900 leading-tight">
                Buat Undangan Pernikahan<br class="hidden md:block"> Digital dengan Elegan
            </h1>
            <p class="mt-6 max-w-2xl mx-auto text-neutral-600 text-base md:text-lg">
                {{ config('app.name') }} membantu Anda membuat, mengelola, dan mempublikasikan undangan pernikahan digital dalam satu akun. Cukup pilih template, isi data, dan bagikan link.
            </p>
            <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ route('register') }}" class="w-full sm:w-auto px-6 py-3 rounded-lg bg-neutral-900 text-white text-sm font-medium hover:bg-neutral-800 transition">
                    Mulai Gratis
                </a>
                <a href="{{ route('login') }}" class="w-full sm:w-auto px-6 py-3 rounded-lg border border-neutral-300 text-sm font-medium text-neutral-800 hover:bg-neutral-100 transition">
                    Masuk ke Akun
                </a>
            </div>

            {{-- Preview card --}}
            <div class="mt-16 mx-auto max-w-4xl rounded-2xl border border-neutral-200 bg-white shadow-sm overflow-hidden">
                <div class="flex items-center gap-2 px-4 py-3 border-b border-neutral-200 bg-neutral-50">
                    <span class="h-2.5 w-2.5 rounded-full bg-red-400"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-yellow-400"></span>
                    <span class="h-2.5 w-2.5 rounded-full bg-green-400"></span>
                    <span class="ml-3 text-xs text-neutral-500">sapatamu.test/i/andi-sari</span>
                </div>
                <div class="p-8 md:p-12 text-center bg-gradient-to-b from-neutral-50 to-white">
                    <p class="text-xs uppercase tracking-[0.3em] text-neutral-400">The Wedding Of</p>
                    <h2 class="mt-3 text-3xl md:text-4xl font-serif text-neutral-900">Andi &amp; Sari</h2>
                    <p class="mt-3 text-sm text-neutral-600">Sabtu, 20 Desember 2026</p>
                    <div class="mt-6 flex items-center justify-center gap-2 text-xs text-neutral-500">
                        <span class="px-3 py-1 rounded-full bg-white border border-neutral-200">RSVP</span>
                        <span class="px-3 py-1 rounded-full bg-white border border-neutral-200">Galeri</span>
                        <span class="px-3 py-1 rounded-full bg-white border border-neutral-200">Musik</span>
                        <span class="px-3 py-1 rounded-full bg-white border border-neutral-200">Ucapan</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Fitur --}}
    <section class="bg-white border-t border-neutral-200">
        <div class="max-w-6xl mx-auto px-6 py-20">
            <div class="text-center max-w-2xl mx-auto">
                <h2 class="text-2xl md:text-3xl font-semibold tracking-tight text-neutral-900">Semua yang Anda butuhkan untuk undangan digital</h2>
                <p class="mt-3 text-neutral-600">Fitur lengkap, mudah digunakan, dan siap dibagikan ke tamu undangan.</p>
            </div>
            <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="rounded-xl border border-neutral-200 p-6">
                    <div class="h-10 w-10 rounded-lg bg-neutral-900 text-white flex items-center justify-center text-sm font-bold">1</div>
                    <h3 class="mt-4 text-base font-semibold">Pilih Template</h3>
                    <p class="mt-2 text-sm text-neutral-600">Beragam template elegan untuk berbagai tema pernikahan.</p>
                </div>
                <div class="rounded-xl border border-neutral-200 p-6">
                    <div class="h-10 w-10 rounded-lg bg-neutral-900 text-white flex items-center justify-center text-sm font-bold">2</div>
                    <h3 class="mt-4 text-base font-semibold">Isi Data Mempelai</h3>
                    <p class="mt-2 text-sm text-neutral-600">Atur informasi mempelai, acara, galeri, musik, dan cerita cinta.</p>
                </div>
                <div class="rounded-xl border border-neutral-200 p-6">
                    <div class="h-10 w-10 rounded-lg bg-neutral-900 text-white flex items-center justify-center text-sm font-bold">3</div>
                    <h3 class="mt-4 text-base font-semibold">Bagikan Link</h3>
                    <p class="mt-2 text-sm text-neutral-600">Publikasikan undangan dengan link unik untuk setiap tamu.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="bg-neutral-900">
        <div class="max-w-6xl mx-auto px-6 py-16 text-center">
            <h2 class="text-2xl md:text-3xl font-semibold text-white">Siap membuat undangan Anda?</h2>
            <p class="mt-3 text-neutral-300 text-sm">Daftar gratis dan mulai buat undangan pertama Anda hari ini.</p>
            <a href="{{ route('register') }}" class="mt-6 inline-block px-6 py-3 rounded-lg bg-white text-neutral-900 text-sm font-medium hover:bg-neutral-100 transition">
                Daftar Sekarang
            </a>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-white border-t border-neutral-200">
        <div class="max-w-6xl mx-auto px-6 py-8 flex flex-col md:flex-row items-center justify-between gap-3 text-sm text-neutral-500">
            <span>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
            <span>Undangan Pernikahan Digital</span>
        </div>
    </footer>

</div>
@endsection