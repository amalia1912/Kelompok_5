@extends('layouts.app')
@section('title', 'Premium')
@section('eyebrow', 'Langganan')
@section('heading', 'Paket Kantongku')
@section('subheading', 'Fitur inti selalu gratis. Premium untuk kamu yang ingin menabung lebih serius.')

@section('content')
@use('App\Support\Money')
@php
    $free = ['Catat pemasukan dan pengeluaran', 'Kategori dan ringkasan mingguan/bulanan', 'Batas anggaran dengan peringatan 80% dan 100%', 'Daftar kebutuhan dan laundry otomatis', '1 target tabungan'];
    $pro  = ['Semua fitur paket Gratis', 'Target tabungan tanpa batas', 'Pengingat setoran mingguan atau bulanan', 'Tantangan menabung mingguan', 'Ekspor laporan bulanan (CSV)'];
    $pill = ['paid' => 'bg-brand-100 text-brand-800', 'pending' => 'bg-amber-100 text-amber-800', 'failed' => 'bg-rose-100 text-rose-800', 'expired' => 'bg-slate-100 text-slate-600'];
@endphp

@if ($user->is_premium)
    <div class="rise mb-8 flex flex-wrap items-center justify-between gap-4 rounded-3xl bg-gradient-to-r from-amber-300 to-amber-400 p-6 text-brand-950 shadow-card">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-widest">Premium aktif</p>
            <p class="mt-1 text-xl font-extrabold">Berlaku sampai {{ $until_label }}</p>
        </div>
        <a href="{{ route('reports.monthly') }}" class="rounded-xl bg-brand-950 px-5 py-3 text-sm font-bold text-white hover:bg-brand-900">Unduh laporan bulan ini</a>
    </div>
@endif

<div class="rise-2 grid gap-6 lg:grid-cols-2">
    <section class="rounded-3xl bg-white p-8 shadow-card ring-1 ring-slate-100">
        <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Gratis</p>
        <p class="num mt-3 text-5xl font-extrabold text-slate-900">Rp 0</p>
        <p class="mt-1 text-sm text-slate-400">selamanya</p>
        <ul class="mt-8 space-y-3.5 text-sm text-slate-700">
            @foreach ($free as $f)
                <li class="flex gap-3"><span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-slate-100 text-[11px] font-bold text-slate-500">✓</span>{{ $f }}</li>
            @endforeach
        </ul>
        <div class="mt-8 rounded-xl bg-slate-100 py-3 text-center text-sm font-bold text-slate-500">{{ $user->is_premium ? 'Paket dasar' : 'Paket kamu saat ini' }}</div>
    </section>

    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-950 via-brand-900 to-brand-700 p-8 text-white shadow-glow">
        <div class="bg-grid absolute inset-0"></div>
        <div class="absolute -right-14 -top-14 h-52 w-52 rounded-full bg-amber-400/90"></div>
        <div class="relative">
            <p class="text-xs font-bold uppercase tracking-widest text-amber-300">Premium</p>
            <p class="num mt-3 text-5xl font-extrabold">{{ Money::rp($price) }}</p>
            <p class="mt-1 text-sm text-brand-200">per bulan</p>
            <ul class="mt-8 space-y-3.5 text-sm">
                @foreach ($pro as $f)
                    <li class="flex gap-3"><span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-amber-400 text-[11px] font-extrabold text-brand-950">✓</span>{{ $f }}</li>
                @endforeach
            </ul>

            @if ($gateway)
                <form method="POST" action="{{ route('premium.checkout') }}" class="mt-8">
                    @csrf
                    <button class="flex w-full items-center justify-center gap-2 rounded-xl bg-amber-400 py-3.5 text-sm font-extrabold text-brand-950 shadow-lg transition hover:bg-amber-300">
                        {{ $user->is_premium ? 'Perpanjang 1 bulan' : 'Bayar sekarang' }} · {{ Money::rp($price) }}
                    </button>
                </form>
                <div class="mt-4 flex flex-wrap items-center justify-center gap-2 text-[11px] font-bold text-brand-100">
                    @foreach (['DANA', 'GoPay', 'ShopeePay', 'OVO', 'QRIS', 'Virtual Account'] as $m)
                        <span class="rounded-full bg-white/10 px-3 py-1 ring-1 ring-white/15">{{ $m }}</span>
                    @endforeach
                </div>
                <p class="mt-3 text-center text-[11px] text-brand-200/80">
                    {{ $sandbox ? 'Mode uji (sandbox): tidak ada uang sungguhan yang berpindah.' : 'Pembayaran diproses aman oleh Midtrans. Premium aktif otomatis setelah bayar.' }}
                </p>
            @else
                <form method="POST" action="{{ route('premium.activate') }}" class="mt-8">
                    @csrf
                    <button class="w-full rounded-xl bg-amber-400 py-3.5 text-sm font-extrabold text-brand-950 shadow-lg transition hover:bg-amber-300">
                        {{ $user->is_premium ? 'Perpanjang 1 bulan (simulasi)' : 'Aktifkan Premium (simulasi)' }}
                    </button>
                    <p class="mt-3 text-center text-[11px] text-brand-200/80">Mode simulasi: isi MIDTRANS_SERVER_KEY di .env untuk pembayaran sungguhan lewat DANA dan lainnya.</p>
                </form>
            @endif
        </div>
    </section>
</div>

@if (count($payments))
    <section class="rise-3 mt-6 rounded-3xl bg-white p-7 shadow-card ring-1 ring-slate-100">
        <h2 class="text-lg font-extrabold tracking-tight text-slate-900">Riwayat pembayaran</h2>
        <ul class="mt-3 divide-y divide-slate-100">
            @foreach ($payments as $p)
                <li class="flex flex-wrap items-center gap-x-6 gap-y-1 py-3.5 text-sm">
                    <span class="min-w-40 font-mono text-xs text-slate-400">{{ $p->order_id }}</span>
                    <span class="flex-1 text-slate-600">{{ $p->date_label }} · <span class="font-semibold">{{ $p->method_label }}</span></span>
                    <span class="num font-extrabold text-slate-900">{{ Money::rp($p->amount) }}</span>
                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $pill[$p->status] }}">{{ $p->status_label }}</span>
                </li>
            @endforeach
        </ul>
    </section>
@endif
@endsection
