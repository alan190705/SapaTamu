@extends('layouts.app')

@section('title', 'Masuk – '.config('app.name'))

@section('body')
<div class="min-h-screen grid md:grid-cols-2 bg-neutral-50">
    {{-- Panel kiri --}}
    <div class="hidden md:flex flex-col justify-between bg-neutral-900 text-white p-12">
        <a href="{{ route('landing') }}" class="flex items-center gap-2">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-white text-neutral-900 text-sm font-bold">S</span>
            <span class="text-lg font-semibold">{{ config('app.name') }}</span>
        </a>
        <div>
            <h2 class="text-3xl font-semibold leading-tight">Selamat datang kembali.</h2>
            <p class="mt-4 text-neutral-300 text-sm max-w-sm">Masuk untuk mengelola undangan pernikahan digital Anda.</p>
        </div>
        <p class="text-xs text-neutral-400">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
    </div>

    {{-- Panel kanan --}}
    <div class="flex items-center justify-center p-6">
        <div class="w-full max-w-md bg-white rounded-2xl border border-neutral-200 p-8 shadow-sm">
            <div class="md:hidden mb-6">
                <a href="{{ route('landing') }}" class="text-lg font-semibold">{{ config('app.name') }}</a>
            </div>
            <h1 class="text-2xl font-semibold">Masuk</h1>
            <p class="text-sm text-neutral-500 mt-1">Masuk ke akun Anda.</p>

            @if($errors->any())
                <div class="mt-5 px-4 py-3 rounded-lg bg-red-50 text-red-700 text-sm">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm focus:outline-none focus:ring-2 focus:ring-neutral-900/20 focus:border-neutral-900">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1.5">Password</label>
                    <input type="password" name="password" required
                        class="w-full px-3.5 py-2.5 rounded-lg border border-neutral-300 text-sm focus:outline-none focus:ring-2 focus:ring-neutral-900/20 focus:border-neutral-900">
                </div>
                <button class="w-full py-2.5 rounded-lg bg-neutral-900 text-white text-sm font-medium hover:bg-neutral-800 transition">
                    Masuk
                </button>
            </form>

            <p class="text-sm text-neutral-500 mt-6 text-center">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-neutral-900 font-medium hover:underline">Daftar</a>
            </p>
        </div>
    </div>
</div>
@endsection