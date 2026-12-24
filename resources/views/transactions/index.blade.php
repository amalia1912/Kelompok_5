@extends('layouts.app')
@section('title', 'Transaksi')
@section('eyebrow', 'Pencatatan')
@section('heading', 'Transaksi')
@section('subheading', 'Catat pemasukan dan pengeluaran sesingkat mungkin. Target: kurang dari 15 detik.')

@section('actions')
    <div class="flex items-center gap-1 rounded-2xl bg-white p-1.5 shadow-card ring-1 ring-slate-100">
        <a href="{{ route('transactions.index', ['month' => $prev_month, 'type' => $type]) }}" class="grid h-9 w-9 place-items-center rounded-xl text-slate-500 hover:bg-slate-100">‹</a>
        <span class="min-w-36 px-2 text-center text-sm font-bold text-slate-800">{{ $month_label }}</span>
        <a href="{{ route('transactions.index', ['month' => $next_month, 'type' => $type]) }}" class="grid h-9 w-9 place-items-center rounded-xl text-slate-500 hover:bg-slate-100">›</a>
    </div>
    @if (auth()->user()->is_premium)
        <a href="{{ route('reports.monthly', ['month' => $month]) }}" class="rounded-xl bg-amber-400 px-4 py-3 text-sm font-bold text-brand-950 shadow hover:bg-amber-300">Ekspor CSV</a>
    @endif
@endsection

@section('content')
@use('App\Support\Money')
<div x-data='{
        type: "out", amount: "", category: null, cats: @json($categories),
        editing: null,
        get visible() { return this.cats.filter(c => c.type === this.type) },
        setType(t) { this.type = t; this.category = null },
        edit(t) { this.editing = t },
        updateUrl(id) { return @json(route("transactions.update", "__ID__")).replace("__ID__", id) },
    }' class="grid gap-6 lg:grid-cols-[400px_1fr]">

    {{-- Form catat cepat --}}
    <section class="rise self-start rounded-3xl bg-white p-6 shadow-card ring-1 ring-slate-100 lg:sticky lg:top-8">
        <h2 class="text-lg font-extrabold tracking-tight text-slate-900">Catat cepat</h2>

        <div class="mt-4 grid grid-cols-2 gap-1 rounded-2xl bg-slate-100 p-1 text-sm font-bold">
            <button type="button" @click="setType('out')" :class="type === 'out' ? 'bg-white text-slate-900 shadow' : 'text-slate-500'" class="rounded-xl py-2.5 transition">Pengeluaran</button>
            <button type="button" @click="setType('in')" :class="type === 'in' ? 'bg-white text-brand-700 shadow' : 'text-slate-500'" class="rounded-xl py-2.5 transition">Pemasukan</button>
        </div>

        <form method="POST" action="{{ route('transactions.store') }}" class="mt-5 space-y-5">
            @csrf
            <input type="hidden" name="type" :value="type">
            <input type="hidden" name="category_id" :value="category">

            <div>
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Nominal</label>
                <div class="mt-1.5 flex items-center rounded-2xl bg-slate-50 px-4 ring-1 ring-slate-200 focus-within:ring-2 focus-within:ring-brand-500">
                    <span class="text-lg font-bold text-slate-400">Rp</span>
                    <input name="amount" type="number" min="1" step="500" x-model="amount" required placeholder="0"
                           class="num w-full border-0 bg-transparent px-3 py-4 text-3xl font-extrabold text-slate-900 placeholder:text-slate-300 focus:ring-0">
                </div>
                <div class="mt-2.5 flex flex-wrap gap-2">
                    @foreach ([10000, 20000, 50000, 100000] as $q)
                        <button type="button" @click="amount = {{ $q }}" class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600 transition hover:bg-brand-100 hover:text-brand-800">{{ Money::short($q) }}</button>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Kategori</label>
                <div class="mt-2 grid grid-cols-3 gap-2">
                    <template x-for="c in visible" :key="c.id">
                        <button type="button" @click="category = c.id"
                                :class="category === c.id ? 'bg-brand-900 text-white ring-brand-900 shadow-lg' : 'bg-white text-slate-700 ring-slate-200 hover:ring-brand-300'"
                                class="flex flex-col items-center gap-1 rounded-2xl px-2 py-3 text-xs font-bold ring-1 transition">
                            <span class="text-xl" x-text="c.icon"></span><span x-text="c.name"></span>
                        </button>
                    </template>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Tanggal</label>
                    <input type="date" name="trans_date" value="{{ $today }}" max="{{ $today }}" required
                           class="mt-1.5 w-full rounded-xl border-0 bg-slate-50 px-3 py-2.5 text-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-brand-500">
                </div>
                <div>
                    <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Catatan</label>
                    <input type="text" name="note" maxlength="160" placeholder="Opsional"
                           class="mt-1.5 w-full rounded-xl border-0 bg-slate-50 px-3 py-2.5 text-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-brand-500">
                </div>
            </div>

            <button :disabled="!category || !amount" class="w-full rounded-2xl bg-gradient-to-r from-brand-700 to-brand-500 px-4 py-4 text-sm font-extrabold text-white shadow-glow transition enabled:hover:brightness-110 disabled:cursor-not-allowed disabled:opacity-40">
                Simpan transaksi
            </button>
        </form>
    </section>

    {{-- Daftar --}}
    <section class="rise-2 min-w-0 space-y-6">
        <div class="grid grid-cols-3 gap-4">
            <div class="rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-100"><p class="text-xs font-semibold text-slate-400">Pemasukan</p><p class="num mt-1 text-xl font-extrabold text-brand-600">{{ Money::short($totals['in']) }}</p></div>
            <div class="rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-100"><p class="text-xs font-semibold text-slate-400">Pengeluaran</p><p class="num mt-1 text-xl font-extrabold text-slate-900">{{ Money::short($totals['out']) }}</p></div>
            <div class="rounded-2xl bg-brand-900 p-5 text-white shadow-glow"><p class="text-xs font-semibold text-brand-200">Selisih</p><p class="num mt-1 text-xl font-extrabold">{{ Money::short($totals['in'] - $totals['out']) }}</p></div>
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-card ring-1 ring-slate-100">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-lg font-extrabold tracking-tight text-slate-900">Riwayat <span class="text-sm font-semibold text-slate-400">({{ count($transactions) }})</span></h2>
                <div class="inline-flex rounded-xl bg-slate-100 p-1 text-xs font-bold">
                    @foreach ([[null, 'Semua'], ['out', 'Keluar'], ['in', 'Masuk']] as [$val, $label])
                        <a href="{{ route('transactions.index', ['month' => $month, 'type' => $val]) }}" class="rounded-lg px-3 py-1.5 {{ $type === $val ? 'bg-white text-slate-900 shadow' : 'text-slate-500' }}">{{ $label }}</a>
                    @endforeach
                </div>
            </div>

            <ul class="mt-3 divide-y divide-slate-100">
                @forelse ($transactions as $t)
                    <li class="group flex items-center gap-4 py-3.5">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl text-xl" style="background: {{ $t->category->color }}22">{{ $t->category->icon }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-bold text-slate-900">{{ $t->note ?: $t->category->name }}</p>
                            <p class="text-xs text-slate-400">{{ $t->category->name }} · {{ $t->date_label }}@if ($t->source !== 'manual') · <span class="font-semibold text-brand-600">{{ $t->source_label }}</span>@endif</p>
                        </div>
                        <p class="num text-sm font-extrabold {{ $t->type === 'in' ? 'text-brand-600' : 'text-slate-900' }}">{{ $t->type === 'in' ? '+' : '−' }}{{ Money::rp($t->amount) }}</p>
                        <div class="flex gap-1 opacity-0 transition group-hover:opacity-100">
                            <button type="button" title="Ubah" @click="edit({ id: {{ $t->id }}, type: '{{ $t->type }}', amount: {{ (int) $t->amount }}, category_id: {{ $t->category_id }}, trans_date: '{{ $t->date_iso }}', note: $el.dataset.note || '' })"
                                    data-note="{{ $t->note }}"
                                    class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700">✎</button>
                            <form method="POST" action="{{ route('transactions.destroy', $t->id) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf @method('DELETE')
                                <button title="Hapus" class="rounded-lg p-2 text-slate-400 hover:bg-rose-50 hover:text-rose-600">🗑</button>
                            </form>
                        </div>
                    </li>
                @empty
                    <li class="py-14 text-center text-sm text-slate-400">Belum ada transaksi di bulan ini.</li>
                @endforelse
            </ul>
        </div>
    </section>

    {{-- Modal ubah --}}
    <div x-show="editing" x-cloak x-transition.opacity class="fixed inset-0 z-50 grid place-items-center bg-slate-900/50 p-4 backdrop-blur-sm" @keydown.escape.window="editing = null">
        <div @click.outside="editing = null" class="w-full max-w-md rounded-3xl bg-white p-7 shadow-2xl">
            <h3 class="text-lg font-extrabold">Ubah transaksi</h3>
            <template x-if="editing">
                <form method="POST" :action="updateUrl(editing.id)" class="mt-5 space-y-4">
                    @csrf @method('PATCH')
                    <input type="hidden" name="type" :value="editing.type">
                    <input name="amount" type="number" min="1" x-model="editing.amount" required class="w-full rounded-xl border-0 bg-slate-50 px-4 py-3 ring-1 ring-slate-200">
                    <select name="category_id" x-model="editing.category_id" class="w-full rounded-xl border-0 bg-slate-50 px-4 py-3 ring-1 ring-slate-200">
                        <template x-for="c in cats.filter(c => c.type === editing.type)" :key="c.id"><option :value="c.id" x-text="c.icon + ' ' + c.name"></option></template>
                    </select>
                    <input type="date" name="trans_date" x-model="editing.trans_date" max="{{ $today }}" class="w-full rounded-xl border-0 bg-slate-50 px-4 py-3 ring-1 ring-slate-200">
                    <input type="text" name="note" x-model="editing.note" maxlength="160" placeholder="Catatan" class="w-full rounded-xl border-0 bg-slate-50 px-4 py-3 ring-1 ring-slate-200">
                    <div class="flex gap-3 pt-2">
                        <button type="button" @click="editing = null" class="flex-1 rounded-xl bg-slate-100 py-3 text-sm font-bold text-slate-600">Batal</button>
                        <button class="flex-1 rounded-xl bg-brand-900 py-3 text-sm font-bold text-white">Simpan</button>
                    </div>
                </form>
            </template>
        </div>
    </div>
</div>
@endsection
