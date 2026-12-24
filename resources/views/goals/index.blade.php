@extends('layouts.app')
@section('title', 'Target')
@section('eyebrow', 'Menabung')
@section('heading', 'Target tabungan')
@section('subheading', 'Tetapkan tujuan, pantau progres, dan setor sedikit demi sedikit.')

@section('content')
@use('App\Support\Money')
@php $u = auth()->user(); @endphp

<div class="grid gap-6 lg:grid-cols-3" x-data="{ adding: false }">
    @foreach ($goals as $g)
        @php
            $circ = 2 * M_PI * 46;
            $done = $g->percent >= 100;
        @endphp
        <article class="rise rounded-3xl bg-white p-6 shadow-card ring-1 ring-slate-100">
            <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                    <h2 class="truncate text-lg font-extrabold tracking-tight text-slate-900">{{ $g->title }}</h2>
                    <p class="mt-0.5 text-xs text-slate-400">Tenggat {{ $g->deadline_label }}@if ($g->deposit_schedule) · setor {{ $g->deposit_schedule }}@endif</p>
                </div>
                <form method="POST" action="{{ route('goals.destroy', $g->id) }}" onsubmit="return confirm('Hapus target ini?')">@csrf @method('DELETE')
                    <button class="rounded-lg p-1.5 text-slate-300 hover:bg-rose-50 hover:text-rose-600" title="Hapus">✕</button>
                </form>
            </div>

            <div class="mt-5 flex items-center gap-5">
                <div class="relative h-28 w-28 shrink-0">
                    <svg viewBox="0 0 110 110" class="h-28 w-28 -rotate-90">
                        <circle cx="55" cy="55" r="46" fill="none" stroke="#f1f5f9" stroke-width="11"/>
                        <circle cx="55" cy="55" r="46" fill="none" stroke="{{ $done ? '#f59e0b' : '#14b88f' }}" stroke-width="11" stroke-linecap="round"
                                stroke-dasharray="{{ round($circ * $g->percent / 100, 1) }} {{ round($circ, 1) }}"/>
                    </svg>
                    <p class="num absolute inset-0 grid place-items-center text-2xl font-extrabold text-slate-900">{{ $g->percent }}<span class="-ml-3 mt-1 text-xs text-slate-400">%</span></p>
                </div>
                <dl class="space-y-2.5 text-sm">
                    <div><dt class="text-xs text-slate-400">Terkumpul</dt><dd class="num font-extrabold text-brand-700">{{ Money::rp($g->saved_amount) }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Target</dt><dd class="num font-bold text-slate-900">{{ Money::rp($g->target_amount) }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Kurang</dt><dd class="num font-bold text-slate-900">{{ Money::rp($g->remaining) }}</dd></div>
                </dl>
            </div>

            <form method="POST" action="{{ route('goals.deposit', $g->id) }}" class="mt-5 flex gap-2">
                @csrf
                <input name="amount" type="number" min="1" required placeholder="Setor (Rp)" class="w-full rounded-xl border-0 bg-slate-50 px-3 py-2.5 text-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-brand-500">
                <button class="rounded-xl bg-brand-900 px-4 text-sm font-bold text-white hover:bg-brand-800">Setor</button>
            </form>

            {{-- Tantangan mingguan (Premium) --}}
            <div class="mt-5 border-t border-slate-100 pt-4">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Tantangan 4 minggu</p>
                    <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold uppercase text-amber-700">Premium</span>
                </div>
                @if (count($g->challenges))
                    <div class="mt-3 grid grid-cols-4 gap-2">
                        @foreach ($g->challenges as $c)
                            <form method="POST" action="{{ route('challenges.toggle', $c->id) }}">@csrf @method('PATCH')
                                <button class="w-full rounded-xl px-1 py-2.5 text-center ring-1 transition {{ $c->is_done ? 'bg-brand-600 text-white ring-brand-600' : 'bg-white text-slate-600 ring-slate-200 hover:ring-brand-300' }}">
                                    <span class="block text-[10px] font-bold uppercase opacity-70">Mgg {{ $c->week }}</span>
                                    <span class="num block text-xs font-extrabold">{{ Money::short($c->amount) }}</span>
                                </button>
                            </form>
                        @endforeach
                    </div>
                @else
                    <form method="POST" action="{{ route('goals.challenge', $g->id) }}" class="mt-3">@csrf
                        <button class="w-full rounded-xl border border-dashed border-slate-300 py-2.5 text-xs font-bold text-slate-500 hover:border-brand-400 hover:text-brand-700">
                            {{ $u->is_premium ? 'Buat tantangan menabung' : '🔒 Buka dengan Premium' }}
                        </button>
                    </form>
                @endif
            </div>
        </article>
    @endforeach

    {{-- Tambah target atau ajakan Premium (KF-11, BR-1) --}}
    @if ($can_add)
        <article class="rise-2 rounded-3xl border-2 border-dashed border-slate-300 bg-white/60 p-6">
            <template x-if="!adding">
                <button @click="adding = true" class="grid h-full min-h-56 w-full place-items-center text-center">
                    <span>
                        <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-brand-100 text-2xl text-brand-700">+</span>
                        <span class="mt-3 block text-sm font-extrabold text-slate-800">Buat target baru</span>
                        <span class="block text-xs text-slate-400">{{ $u->is_premium ? 'Tanpa batas jumlah' : 'Paket Gratis: 1 target' }}</span>
                    </span>
                </button>
            </template>
            <form x-show="adding" x-cloak method="POST" action="{{ route('goals.store') }}" class="space-y-3">
                @csrf
                <h2 class="text-lg font-extrabold">Target baru</h2>
                <input name="title" required maxlength="80" placeholder="Contoh: Dana darurat" class="w-full rounded-xl border-0 bg-white px-3 py-2.5 text-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-brand-500">
                <input name="target_amount" type="number" min="1" required placeholder="Nominal target (Rp)" class="w-full rounded-xl border-0 bg-white px-3 py-2.5 text-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-brand-500">
                <input name="deadline" type="date" class="w-full rounded-xl border-0 bg-white px-3 py-2.5 text-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-brand-500">
                @if ($u->is_premium)
                    <select name="deposit_schedule" class="w-full rounded-xl border-0 bg-white px-3 py-2.5 text-sm ring-1 ring-slate-200">
                        <option value="">Tanpa pengingat setoran</option><option value="mingguan">Ingatkan setoran mingguan</option><option value="bulanan">Ingatkan setoran bulanan</option>
                    </select>
                @endif
                <button class="w-full rounded-xl bg-brand-900 py-3 text-sm font-bold text-white">Simpan target</button>
            </form>
        </article>
    @else
        <article class="rise-2 relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-900 to-brand-700 p-7 text-white shadow-glow {{ $upgrade ? 'ring-4 ring-amber-300' : '' }}">
            <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-amber-400/90"></div>
            <div class="relative">
                <span class="rounded-full bg-white/15 px-3 py-1 text-[11px] font-bold uppercase tracking-widest text-amber-200">Premium</span>
                <h2 class="mt-4 text-2xl font-extrabold leading-tight">Target kedua menunggumu.</h2>
                <p class="mt-2 text-sm text-brand-100/85">Paket Gratis dibatasi 1 target tabungan. Upgrade untuk target tanpa batas, pengingat setoran, dan tantangan mingguan.</p>
                <a href="{{ route('premium') }}" class="mt-6 inline-flex rounded-xl bg-amber-400 px-5 py-3 text-sm font-extrabold text-brand-950 hover:bg-amber-300">Lihat paket Premium · Rp 12.000/bln</a>
            </div>
        </article>
    @endif
</div>
@endsection
