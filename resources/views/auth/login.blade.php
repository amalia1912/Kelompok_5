@extends('layouts.guest')
@section('title', 'Masuk')

@section('content')
    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Selamat datang kembali</h1>
    <p class="mt-2 text-sm text-slate-500">Masuk untuk melihat ringkasan keuanganmu hari ini.</p>

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <label for="email" class="text-sm font-semibold text-slate-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com"
                   class="mt-1.5 w-full rounded-xl border-0 bg-white px-4 py-3 text-sm shadow-card ring-1 ring-slate-200 placeholder:text-slate-400 focus:ring-2 focus:ring-brand-500">
            @error('email') <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="text-sm font-semibold text-slate-700">Kata sandi</label>
            <input id="password" name="password" type="password" required placeholder="••••••••"
                   class="mt-1.5 w-full rounded-xl border-0 bg-white px-4 py-3 text-sm shadow-card ring-1 ring-slate-200 placeholder:text-slate-400 focus:ring-2 focus:ring-brand-500">
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500"> Ingat saya
        </label>
        <button class="w-full rounded-xl bg-gradient-to-r from-brand-700 to-brand-500 px-4 py-3.5 text-sm font-bold text-white shadow-glow transition hover:brightness-110">
            Masuk
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">Belum punya akun?
        <a href="{{ route('register') }}" class="font-bold text-brand-700 hover:underline">Daftar gratis</a>
    </p>

    <div class="mt-8 rounded-2xl border border-dashed border-slate-300 bg-white/70 p-4 text-xs text-slate-500">
        <p class="font-bold text-slate-700">Akun demo (setelah db:seed)</p>
        <p class="mt-1">Gratis: <span class="font-mono">chila@kantongku.test</span> · Premium: <span class="font-mono">nabila@kantongku.test</span></p>
        <p>Kata sandi: <span class="font-mono">password</span></p>
    </div>
@endsection
