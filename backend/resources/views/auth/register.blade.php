@extends('layouts.app')

@section('title', 'Daftar – '.config('app.name'))

@section('body')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400;1,500&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    .au { --green: #1D242B; --gold: #9B6B38; --paper: #F6F3EC; --line: #E6E0D4; --muted: #68645C;
          font-family: 'Plus Jakarta Sans', system-ui, sans-serif; background: var(--paper); color: #1D242B; -webkit-font-smoothing: antialiased; }
    .au .serif { font-family: 'Cormorant Garamond', Georgia, serif; }
    .au .field { width: 100%; padding: .8rem .95rem; font-size: .95rem; background: #fff; border: 1px solid var(--line); border-radius: .6rem; transition: border-color .2s, box-shadow .2s; }
    .au .field:focus { outline: none; border-color: var(--gold); box-shadow: 0 0 0 3px color-mix(in srgb, var(--gold) 25%, transparent); }
    .au .btn { display: inline-flex; width: 100%; align-items: center; justify-content: center; padding: .9rem 1.5rem; border-radius: 999px; background: var(--green); color: #fff; font-size: .95rem; font-weight: 500; transition: opacity .2s; }
    .au .btn:hover { opacity: .9; }
    .au a:focus-visible, .au button:focus-visible { outline: 2px solid var(--gold); outline-offset: 3px; }
    .au .arch { border-radius: 999px 999px 0 0; }
</style>

<div class="au min-h-screen grid md:grid-cols-2">
    {{-- Panel kiri --}}
    <div class="relative hidden md:flex flex-col justify-between overflow-hidden bg-[var(--green)] text-white p-12">
        <img src="{{ asset('images/hero-wedding.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-25">
        <div class="absolute inset-0" style="background: linear-gradient(160deg, rgba(29,36,43,0.92) 0%, rgba(29,36,43,0.75) 100%);"></div>
        <div class="absolute -bottom-24 -right-16 h-[26rem] w-72 border border-[var(--gold)]/40 arch" aria-hidden="true"></div>
        <div class="absolute -bottom-24 -right-8 h-[26rem] w-72 border border-[var(--gold)]/20 arch" aria-hidden="true"></div>

        <a href="{{ route('landing') }}" class="relative flex items-center gap-2.5">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[var(--gold)] text-[var(--green)] serif text-xl font-semibold">S</span>
            <span class="serif text-2xl font-semibold">{{ config('app.name') }}</span>
        </a>

        <div class="relative">
            <h2 class="serif text-5xl font-medium leading-[1.05]">Mulai buat <em class="text-[var(--gold)]">undangan</em> Anda.</h2>
            <p class="mt-5 max-w-sm text-white/70 leading-relaxed">Buat akun gratis dan buat undangan pernikahan digital pertama Anda.</p>
        </div>

        <p class="relative text-xs text-white/50">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
    </div>

    {{-- Panel kanan --}}
    <div class="flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-sm">
            <a href="{{ route('landing') }}" class="md:hidden mb-10 flex items-center gap-2.5">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[var(--green)] text-[var(--gold)] serif text-xl font-semibold">S</span>
                <span class="serif text-2xl font-semibold text-[var(--green)]">{{ config('app.name') }}</span>
            </a>

            <h1 class="serif text-5xl font-medium text-[var(--green)]">Daftar</h1>
            <p class="mt-2 text-[var(--muted)]">Buat akun customer baru.</p>

            @if($errors->any())
                <div role="alert" class="mt-6 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-medium">Nama</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="field">
                </div>
                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="field">
                </div>
                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium">Password</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required autocomplete="new-password" class="field pr-24">
                        <button type="button" data-toggle-password="password" class="absolute inset-y-0 right-3 text-xs text-[var(--muted)] hover:text-[var(--green)]">Lihat</button>
                    </div>
                </div>
                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium">Konfirmasi password</label>
                    <div class="relative">
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="field pr-24">
                        <button type="button" data-toggle-password="password_confirmation" class="absolute inset-y-0 right-3 text-xs text-[var(--muted)] hover:text-[var(--green)]">Lihat</button>
                    </div>
                </div>

                <button class="btn mt-2">Daftar</button>
            </form>

            <p class="mt-8 text-center text-sm text-[var(--muted)]">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="font-medium text-[var(--green)] underline underline-offset-4 decoration-[var(--gold)]">Masuk</a>
            </p>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('[data-toggle-password]').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.togglePassword);
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Sembunyikan' : 'Lihat';
        });
    });
</script>
@endsection