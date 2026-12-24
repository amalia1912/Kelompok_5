@extends('layouts.app')
@section('title', 'Admin')
@section('eyebrow', 'Panel admin')
@section('heading', 'Ringkasan bisnis')
@section('subheading', 'Pertumbuhan pengguna dan pendapatan Premium. Isi transaksi pribadi pengguna sengaja tidak ditampilkan.')

@section('content')
@use('App\Support\Money')
@php
    $pill = ['paid' => 'bg-brand-100 text-brand-800', 'pending' => 'bg-amber-100 text-amber-800', 'failed' => 'bg-rose-100 text-rose-800', 'expired' => 'bg-slate-100 text-slate-600'];
    $cards = [
        ['Total pengguna', number_format($kpi['users'], 0, ',', '.'), '+' . $kpi['new_30d'] . ' dalam 30 hari', 'bg-sky-100 text-sky-700', '👥'],
        ['Premium aktif', number_format($kpi['premium'], 0, ',', '.'), 'Konversi ' . $kpi['conversion'] . '% dari pengguna', 'bg-amber-100 text-amber-700', '✨'],
        ['Pendapatan bulan ini', Money::rp($kpi['revenue_month']), 'Pembayaran berhasil', 'bg-brand-100 text-brand-700', '💰'],
        ['Pendapatan total', Money::rp($kpi['revenue_total']), 'Sejak peluncuran', 'bg-violet-100 text-violet-700', '📈'],
    ];
@endphp

<section class="rise grid grid-cols-2 gap-4 lg:grid-cols-4">
    @foreach ($cards as [$label, $value, $sub, $chip, $emoji])
        <div class="rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-100">
            <span class="grid h-10 w-10 place-items-center rounded-xl text-lg {{ $chip }}">{{ $emoji }}</span>
            <p class="mt-4 text-xs font-semibold text-slate-400">{{ $label }}</p>
            <p class="num mt-1 text-2xl font-extrabold text-slate-900">{{ $value }}</p>
            <p class="mt-0.5 text-[11px] text-slate-400">{{ $sub }}</p>
        </div>
    @endforeach
</section>

<section class="rise-2 mt-6 grid gap-6 lg:grid-cols-2">
    <div class="rounded-3xl bg-white p-7 shadow-card ring-1 ring-slate-100">
        <h2 class="text-lg font-extrabold tracking-tight text-slate-900">Pendaftar per bulan</h2>
        <p class="text-sm text-slate-500">Akun baru, 6 bulan terakhir.</p>
        <div class="mt-5 h-60"><canvas id="signups"></canvas></div>
    </div>
    <div class="rounded-3xl bg-white p-7 shadow-card ring-1 ring-slate-100">
        <h2 class="text-lg font-extrabold tracking-tight text-slate-900">Pendapatan Premium</h2>
        <p class="text-sm text-slate-500">Pembayaran berhasil per bulan.</p>
        <div class="mt-5 h-60"><canvas id="revenue"></canvas></div>
    </div>
</section>

<section class="rise-3 mt-6 grid gap-6 lg:grid-cols-2">
    <div class="rounded-3xl bg-white p-7 shadow-card ring-1 ring-slate-100">
        <div class="flex items-center justify-between"><h2 class="text-lg font-extrabold tracking-tight text-slate-900">Pembayaran terbaru</h2><a href="{{ route('admin.payments') }}" class="text-sm font-bold text-brand-700 hover:underline">Semua →</a></div>
        <ul class="mt-3 divide-y divide-slate-100">
            @forelse ($recent_payments as $p)
                <li class="flex items-center gap-3 py-3 text-sm">
                    <div class="min-w-0 flex-1"><p class="truncate font-bold text-slate-900">{{ $p->user->name }}</p><p class="text-xs text-slate-400">{{ $p->date_label }} · {{ $p->method_label }}</p></div>
                    <span class="num font-extrabold text-slate-900">{{ Money::rp($p->amount) }}</span>
                    <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $pill[$p->status] }}">{{ $p->status_label }}</span>
                </li>
            @empty
                <li class="py-8 text-center text-sm text-slate-400">Belum ada pembayaran.</li>
            @endforelse
        </ul>
    </div>
    <div class="rounded-3xl bg-white p-7 shadow-card ring-1 ring-slate-100">
        <div class="flex items-center justify-between"><h2 class="text-lg font-extrabold tracking-tight text-slate-900">Pengguna terbaru</h2><a href="{{ route('admin.users') }}" class="text-sm font-bold text-brand-700 hover:underline">Semua →</a></div>
        <ul class="mt-3 divide-y divide-slate-100">
            @foreach ($recent_users as $u)
                <li class="flex items-center gap-3 py-3 text-sm">
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-brand-100 text-xs font-bold text-brand-800">{{ $u->initials }}</span>
                    <div class="min-w-0 flex-1"><p class="truncate font-bold text-slate-900">{{ $u->name }}</p><p class="truncate text-xs text-slate-400">{{ $u->email }}</p></div>
                    <span class="text-xs text-slate-400">{{ $u->joined_label }}</span>
                    <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $u->is_premium ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' }}">{{ $u->is_premium ? 'Premium' : 'Gratis' }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endsection

@push('scripts')
<script>
    Chart.defaults.font.family = '"Plus Jakarta Sans", system-ui, sans-serif';
    Chart.defaults.color = '#94a3b8';
    const chart = @json($chart);
    const axes = { x: { grid: { display: false }, border: { display: false } }, y: { border: { display: false }, grid: { color: '#f1f5f9' }, beginAtZero: true } };

    new Chart(document.getElementById('signups'), {
        type: 'bar',
        data: { labels: chart.labels, datasets: [{ label: 'Pendaftar', data: chart.signups, backgroundColor: '#14b88f', borderRadius: 8, maxBarThickness: 34 }] },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { ...axes, y: { ...axes.y, ticks: { precision: 0 } } } },
    });

    new Chart(document.getElementById('revenue'), {
        type: 'line',
        data: { labels: chart.labels, datasets: [{ label: 'Pendapatan', data: chart.revenue, borderColor: '#f59e0b', backgroundColor: 'rgba(245,158,11,.15)', fill: true, tension: .35, pointRadius: 4, pointBackgroundColor: '#f59e0b' }] },
        options: { maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => ' Rp ' + new Intl.NumberFormat('id-ID').format(c.parsed.y) } } },
                   scales: { ...axes, y: { ...axes.y, ticks: { callback: (v) => v >= 1000 ? (v / 1000) + ' rb' : v } } } },
    });
</script>
@endpush
