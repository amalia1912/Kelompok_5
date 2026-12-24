@extends('layouts.guest')
@section('title', 'Daftar')

@section('content')
    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900">Mulai atur uangmu</h1>
    <p class="mt-2 text-sm text-slate-500">Gratis selamanya untuk fitur inti. Premium opsional.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
        @csrf
        @foreach ([['name', 'Nama lengkap', 'text', 'Chila Anjani'], ['email', 'Email', 'email', 'nama@email.com'], ['password', 'Kata sandi (min. 8 karakter)', 'password', '••••••••'], ['password_confirmation', 'Ulangi kata sandi', 'password', '••••••••']] as [$field, $label, $type, $ph])
            <div>
                <label for="{{ $field }}" class="text-sm font-semibold text-slate-700">{{ $label }}</label>
                <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" required placeholder="{{ $ph }}"
                       @if ($type !== 'password') value="{{ old($field) }}" @endif
                       class="mt-1.5 w-full rounded-xl border-0 bg-white px-4 py-3 text-sm shadow-card ring-1 ring-slate-200 placeholder:text-slate-400 focus:ring-2 focus:ring-brand-500">
                @error($field) <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
            </div>
        @endforeach
        <button class="w-full rounded-xl bg-gradient-to-r from-brand-700 to-brand-500 px-4 py-3.5 text-sm font-bold text-white shadow-glow transition hover:brightness-110">
            Buat akun
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">Sudah punya akun?
        <a href="{{ route('login') }}" class="font-bold text-brand-700 hover:underline">Masuk</a>
    </p>
@endsection
