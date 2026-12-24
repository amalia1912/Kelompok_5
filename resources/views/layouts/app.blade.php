@extends('layouts.base')

@section('body')
@php
    $u = auth()->user();
    $nav = [
        ['dashboard', 'Beranda', 'M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25'],
        ['transactions.index', 'Transaksi', 'M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5'],
        ['needs.index', 'Kebutuhan', 'M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z'],
        ['goals.index', 'Target', 'M3 3v1.5M3 21v-6m0 0l2.77-.693a9 9 0 016.208.682l.108.054a9 9 0 006.086.71l3.114-.732a48.524 48.524 0 01-.005-10.499l-3.11.732a9 9 0 01-6.085-.711l-.108-.054a9 9 0 00-6.208-.682L3 4.5M3 15V4.5'],
        ['premium', 'Premium', 'M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z'],
    ];
    if ($u->is_admin) {
        $nav = [
            ['admin.dashboard', 'Ringkasan', 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z'],
            ['admin.users', 'Pengguna', 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
            ['admin.payments', 'Pembayaran', 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z'],
        ];
    }
@endphp

<div class="min-h-full lg:flex">
    {{-- Sidebar desktop --}}
    <aside class="hidden lg:fixed lg:inset-y-0 lg:flex lg:w-72 lg:flex-col bg-gradient-to-b from-brand-950 via-brand-900 to-brand-950 text-white">
        <div class="bg-grid absolute inset-0 opacity-60 pointer-events-none"></div>
        <div class="relative flex h-full flex-col px-5 py-6">
            <a href="{{ $u->is_admin ? route('admin.dashboard') : route('dashboard') }}" class="flex items-center gap-3 px-2">
                <span class="grid h-10 w-10 place-items-center rounded-2xl bg-gradient-to-br from-amber-300 to-amber-500 text-brand-950 shadow-lg shadow-amber-500/30">
                    <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8a3 3 0 013-3h10a3 3 0 013 3v9a3 3 0 01-3 3H7a3 3 0 01-3-3V8z"/><path d="M16 12h4v4h-4a2 2 0 010-4z"/></svg>
                </span>
                <span>
                    <span class="block text-lg font-extrabold tracking-tight">Kantongku</span>
                    <span class="block text-[11px] font-medium uppercase tracking-[0.18em] text-brand-300">Keuangan harian</span>
                </span>
            </a>

            <nav class="mt-10 space-y-1.5">
                @foreach ($nav as [$route, $label, $path])
                    @php $active = request()->routeIs($route); @endphp
                    <a href="{{ route($route) }}"
                       class="group flex items-center gap-3 rounded-xl px-3.5 py-3 text-sm font-semibold transition {{ $active ? 'bg-white/10 text-white ring-1 ring-white/15' : 'text-brand-100/70 hover:bg-white/5 hover:text-white' }}">
                        <svg viewBox="0 0 24 24" class="h-5 w-5 {{ $active ? 'text-amber-300' : 'text-brand-300/70 group-hover:text-brand-200' }}" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $path }}"/></svg>
                        {{ $label }}
                        @if ($route === 'premium' && ! $u->is_premium && ! $u->is_admin)
                            <span class="ml-auto rounded-full bg-amber-400/90 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-brand-950">Upgrade</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="mt-auto space-y-4">
                @if ($u->is_admin)
                    <div class="rounded-2xl bg-white/5 p-4 ring-1 ring-white/10">
                        <p class="text-xs font-bold uppercase tracking-widest text-amber-300">Mode Admin</p>
                        <p class="mt-1 text-sm text-brand-50/80">Kelola pengguna dan pembayaran. Isi transaksi pribadi pengguna tidak ditampilkan.</p>
                    </div>
                @elseif ($u->is_premium)
                    <div class="rounded-2xl bg-gradient-to-br from-amber-300/20 to-amber-500/10 p-4 ring-1 ring-amber-300/30">
                        <p class="text-xs font-bold uppercase tracking-widest text-amber-300">Paket Premium</p>
                        <p class="mt-1 text-sm text-brand-50/90">Semua fitur aktif. Terima kasih sudah mendukung Kantongku.</p>
                    </div>
                @else
                    <a href="{{ route('premium') }}" class="block rounded-2xl bg-white/5 p-4 ring-1 ring-white/10 transition hover:bg-white/10">
                        <p class="text-xs font-bold uppercase tracking-widest text-amber-300">Paket Gratis</p>
                        <p class="mt-1 text-sm text-brand-50/80">Buka target tanpa batas, pengingat setoran, dan ekspor laporan.</p>
                        <p class="mt-2 text-xs font-semibold text-amber-200">Rp 12.000 / bulan →</p>
                    </a>
                @endif

                <div class="flex items-center gap-3 rounded-2xl bg-black/20 p-3">
                    <span class="grid h-10 w-10 place-items-center rounded-full bg-brand-500 text-sm font-bold">{{ $u->initials }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold">{{ $u->name }}</p>
                        <p class="truncate text-xs text-brand-200/70">{{ $u->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button title="Keluar" class="rounded-lg p-2 text-brand-200/70 transition hover:bg-white/10 hover:text-white">
                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <div class="min-w-0 flex-1 lg:pl-72">
        {{-- Top bar mobile --}}
        <div class="sticky top-0 z-30 flex items-center justify-between bg-brand-950 px-4 py-3 text-white lg:hidden">
            <span class="text-base font-extrabold tracking-tight">Kantongku</span>
            <span class="grid h-8 w-8 place-items-center rounded-full bg-brand-500 text-xs font-bold">{{ $u->initials }}</span>
        </div>

        <main class="mx-auto max-w-7xl px-4 pb-28 pt-6 sm:px-6 lg:px-10 lg:pb-12 lg:pt-10">
            <header class="rise mb-8 flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-brand-600">@yield('eyebrow', 'Kantongku')</p>
                    <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">@yield('heading')</h1>
                    <p class="mt-1.5 max-w-2xl text-sm text-slate-500">@yield('subheading')</p>
                </div>
                <div class="flex items-center gap-3">@yield('actions')</div>
            </header>

            @include('partials.flash')

            @yield('content')
        </main>
    </div>
</div>

{{-- Bottom nav mobile --}}
<nav style="grid-template-columns: repeat({{ count($nav) }}, minmax(0, 1fr))" class="fixed inset-x-0 bottom-0 z-40 grid border-t border-slate-200 bg-white/95 backdrop-blur lg:hidden">
    @foreach ($nav as [$route, $label, $path])
        @php $active = request()->routeIs($route); @endphp
        <a href="{{ route($route) }}" class="flex flex-col items-center gap-1 py-2.5 text-[11px] font-semibold {{ $active ? 'text-brand-700' : 'text-slate-400' }}">
            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $path }}"/></svg>
            {{ $label }}
        </a>
    @endforeach
</nav>
@endsection
