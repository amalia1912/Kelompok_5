@extends('layouts.app')
@section('title', 'Kebutuhan')
@section('eyebrow', 'Perencanaan')
@section('heading', 'Kebutuhan harian')
@section('subheading', 'Rencanakan belanja non-jajan dan catat laundry. Keduanya otomatis menjadi pengeluaran, tanpa catat dua kali.')

@section('content')
@use('App\Support\Money')
@php
    $prio = [
        'tinggi' => ['Tinggi', 'bg-rose-100 text-rose-700'],
        'sedang' => ['Sedang', 'bg-amber-100 text-amber-700'],
        'rendah' => ['Rendah', 'bg-slate-100 text-slate-600'],
    ];
@endphp

<section class="rise grid gap-4 sm:grid-cols-3">
    <div class="rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-100">
        <p class="text-xs font-semibold text-slate-400">Total belum dibeli</p>
        <p class="num mt-1 text-2xl font-extrabold text-slate-900">{{ Money::rp($planned) }}</p>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-100">
        <p class="text-xs font-semibold text-slate-400">Sisa anggaran bulan ini</p>
        <p class="num mt-1 text-2xl font-extrabold {{ $budget['remaining'] < 0 ? 'text-rose-600' : 'text-brand-700' }}">{{ Money::rp(max(0, $budget['remaining'])) }}</p>
    </div>
    <div class="rounded-2xl p-5 shadow-card ring-1 {{ $exceeds ? 'bg-amber-50 ring-amber-200' : 'bg-brand-900 text-white ring-brand-900' }}">
        <p class="text-xs font-semibold {{ $exceeds ? 'text-amber-700' : 'text-brand-200' }}">Rekomendasi</p>
        <p class="mt-1 text-sm font-bold leading-snug {{ $exceeds ? 'text-amber-900' : '' }}">
            {{ $exceeds ? 'Total melebihi sisa anggaran. Tunda barang prioritas rendah dulu.' : 'Masih muat di sisa anggaran. Aman untuk belanja.' }}
        </p>
    </div>
</section>

<div class="rise-2 mt-6 grid gap-6 lg:grid-cols-[1fr_400px]">
    {{-- Daftar kebutuhan --}}
    <section class="min-w-0 rounded-3xl bg-white p-6 shadow-card ring-1 ring-slate-100" x-data="{ open: false }">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-extrabold tracking-tight text-slate-900">Daftar kebutuhan</h2>
            <button @click="open = !open" class="rounded-xl bg-brand-900 px-4 py-2.5 text-xs font-bold text-white hover:bg-brand-800" x-text="open ? 'Tutup' : '+ Tambah barang'"></button>
        </div>

        <form x-show="open" x-cloak x-transition method="POST" action="{{ route('needs.store') }}" class="mt-4 grid gap-3 rounded-2xl bg-slate-50 p-4 sm:grid-cols-[1fr_140px_130px_auto]">
            @csrf
            <input name="item_name" required maxlength="80" placeholder="Nama barang (mis. odol)" class="rounded-xl border-0 bg-white px-3 py-2.5 text-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-brand-500">
            <input name="est_price" type="number" min="1" required placeholder="Perkiraan harga" class="rounded-xl border-0 bg-white px-3 py-2.5 text-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-brand-500">
            <select name="priority" class="rounded-xl border-0 bg-white px-3 py-2.5 text-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-brand-500">
                <option value="tinggi">Prioritas tinggi</option><option value="sedang" selected>Sedang</option><option value="rendah">Rendah</option>
            </select>
            <button class="rounded-xl bg-brand-600 px-5 text-sm font-bold text-white">Simpan</button>
        </form>

        <ul class="mt-4 space-y-3">
            @forelse ($needs as $n)
                <li x-data="{ buy: false }" class="rounded-2xl p-4 ring-1 {{ $n->is_bought ? 'bg-slate-50 ring-slate-100' : 'bg-white ring-slate-200' }}">
                    <div class="flex items-center gap-4">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl {{ $n->is_bought ? 'bg-brand-100 text-brand-700' : 'bg-slate-100' }} text-lg">{{ $n->is_bought ? '✓' : '🧴' }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-bold {{ $n->is_bought ? 'text-slate-400 line-through' : 'text-slate-900' }}">{{ $n->item_name }}</p>
                            <div class="mt-1 flex items-center gap-2">
                                <span class="rounded-full px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide {{ $prio[$n->priority][1] }}">{{ $prio[$n->priority][0] }}</span>
                                @if ($n->is_bought)<span class="text-xs font-semibold text-brand-600">Sudah tercatat sebagai pengeluaran</span>@endif
                            </div>
                        </div>
                        <p class="num text-sm font-extrabold text-slate-900">{{ Money::rp($n->est_price) }}</p>
                        @if (! $n->is_bought)
                            <button @click="buy = !buy" class="rounded-xl bg-brand-50 px-3.5 py-2 text-xs font-bold text-brand-800 ring-1 ring-brand-200 hover:bg-brand-100">Sudah dibeli</button>
                            <form method="POST" action="{{ route('needs.destroy', $n->id) }}">@csrf @method('DELETE')
                                <button class="rounded-lg p-2 text-slate-300 hover:bg-rose-50 hover:text-rose-600" title="Hapus">✕</button>
                            </form>
                        @endif
                    </div>
                    @if (! $n->is_bought)
                        <form x-show="buy" x-cloak x-transition method="POST" action="{{ route('needs.purchase', $n->id) }}" class="mt-3 flex items-center gap-2 border-t border-slate-100 pt-3">
                            @csrf @method('PATCH')
                            <input name="actual_price" type="number" min="1" placeholder="Harga asli (opsional)" class="w-full rounded-xl border-0 bg-slate-50 px-3 py-2 text-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-brand-500">
                            <button class="whitespace-nowrap rounded-xl bg-brand-900 px-4 py-2 text-xs font-bold text-white">Catat pengeluaran</button>
                        </form>
                    @endif
                </li>
            @empty
                <li class="py-12 text-center text-sm text-slate-400">Belum ada daftar kebutuhan.</li>
            @endforelse
        </ul>
    </section>

    {{-- Laundry --}}
    <section class="self-start rounded-3xl bg-white p-6 shadow-card ring-1 ring-slate-100" x-data="{ kg: '', price: 8000, get total() { return Math.round((this.kg || 0) * (this.price || 0)) } }">
        <div class="flex items-center gap-3">
            <span class="grid h-11 w-11 place-items-center rounded-2xl bg-sky-100 text-xl">🧺</span>
            <div><h2 class="text-lg font-extrabold tracking-tight text-slate-900">Laundry</h2><p class="text-xs text-slate-400">Berat × harga per kg</p></div>
        </div>

        <div class="mt-5 grid grid-cols-2 gap-3">
            <div class="rounded-2xl bg-sky-50 p-4"><p class="text-[11px] font-semibold text-sky-700">Bulan ini</p><p class="num mt-1 text-lg font-extrabold text-sky-950">{{ Money::rp($laundry_month) }}</p></div>
            <div class="rounded-2xl bg-slate-50 p-4"><p class="text-[11px] font-semibold text-slate-500">Rata-rata / bulan</p><p class="num mt-1 text-lg font-extrabold text-slate-900">{{ Money::rp($laundry_avg) }}</p></div>
        </div>

        <form method="POST" action="{{ route('laundry.store') }}" class="mt-5 space-y-3">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <input name="weight_kg" type="number" step="0.1" min="0.1" x-model="kg" required placeholder="Berat (kg)" class="rounded-xl border-0 bg-slate-50 px-3 py-2.5 text-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-brand-500">
                <input name="price_per_kg" type="number" min="1" x-model="price" required placeholder="Harga / kg" class="rounded-xl border-0 bg-slate-50 px-3 py-2.5 text-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-brand-500">
            </div>
            <input type="date" name="laundry_date" value="{{ $today }}" max="{{ $today }}" class="w-full rounded-xl border-0 bg-slate-50 px-3 py-2.5 text-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-brand-500">
            <div class="flex items-center justify-between rounded-2xl bg-brand-900 px-4 py-3 text-white">
                <span class="text-xs font-semibold text-brand-200">Total biaya</span>
                <span class="num text-lg font-extrabold" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(total)"></span>
            </div>
            <button class="w-full rounded-xl bg-brand-600 py-3 text-sm font-bold text-white hover:bg-brand-500">Catat laundry</button>
        </form>

        @if (count($laundry))
            <ul class="mt-5 divide-y divide-slate-100 border-t border-slate-100 text-sm">
                @foreach ($laundry as $l)
                    <li class="flex items-center justify-between py-2.5">
                        <span class="text-slate-600">{{ $l->date_label }} · <span class="font-semibold">{{ rtrim(rtrim(number_format($l->weight_kg, 1, ',', '.'), '0'), ',') }} kg</span></span>
                        <span class="num font-bold text-slate-900">{{ Money::rp($l->total) }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>
@endsection
