@extends('layouts.base')

@section('body')
<div class="grid min-h-full lg:grid-cols-[1.05fr_1fr]">
    {{-- Panel brand --}}
    <div class="relative hidden overflow-hidden bg-gradient-to-br from-brand-950 via-brand-900 to-brand-700 p-12 text-white lg:flex lg:flex-col">
        <div class="bg-grid absolute inset-0"></div>
        <div class="absolute -right-24 -top-24 h-80 w-80 rounded-full bg-amber-400/90 blur-[2px]"></div>
        <div class="absolute -bottom-32 -left-16 h-96 w-96 rounded-full bg-brand-400/30 blur-3xl"></div>

        <a href="{{ route('home') }}" class="relative flex items-center gap-3">
            <span class="grid h-11 w-11 place-items-center rounded-2xl bg-white text-brand-900 shadow-lg">
                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8a3 3 0 013-3h10a3 3 0 013 3v9a3 3 0 01-3 3H7a3 3 0 01-3-3V8z"/><path d="M16 12h4v4h-4a2 2 0 010-4z"/></svg>
            </span>
            <span class="text-xl font-extrabold tracking-tight">Kantongku</span>
        </a>

        <div class="relative my-auto max-w-lg">
            <p class="text-xs font-bold uppercase tracking-[0.25em] text-brand-200">Pengelolaan keuangan harian</p>
            <h2 class="mt-4 text-5xl font-extrabold leading-[1.05] tracking-tight">Uang saku habis? Sekarang kamu tahu ke mana perginya.</h2>
            <p class="mt-5 text-lg text-brand-100/80">Catat dalam hitungan detik, pantau anggaran, dan wujudkan target tabungan, langsung dari browser di HP atau laptop.</p>

            <div class="mt-10 grid grid-cols-3 gap-4">
                @foreach ([['< 15 dtk', 'catat satu transaksi'], ['80% / 100%', 'peringatan anggaran'], ['Otomatis', 'kebutuhan & laundry']] as [$a, $b])
                    <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15 backdrop-blur">
                        <p class="text-xl font-extrabold text-amber-300">{{ $a }}</p>
                        <p class="mt-1 text-xs text-brand-100/80">{{ $b }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <p class="relative text-xs text-brand-200/70">TI23C · Kelompok 5</p>
    </div>

    {{-- Form --}}
    <div class="flex items-center justify-center px-6 py-12 sm:px-12">
        <div class="rise w-full max-w-md">
            <div class="mb-8 flex items-center gap-3 lg:hidden">
                <span class="grid h-10 w-10 place-items-center rounded-2xl bg-brand-900 text-white">K</span>
                <span class="text-lg font-extrabold tracking-tight">Kantongku</span>
            </div>
            @yield('content')
        </div>
    </div>
</div>
@endsection
