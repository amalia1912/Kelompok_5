@extends('layouts.app')
@section('title', 'Beranda')
@section('eyebrow', now()->translatedFormat('l, d F Y'))
@section('heading', 'Halo, ' . explode(' ', auth()->user()->name)[0] . ' 👋')
@section('subheading', 'Ringkasan keuangan kamu bulan ini, lengkap dengan anggaran dan arus kas.')

@section('actions')
    <a href="{{ route('transactions.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-brand-900 px-5 py-3 text-sm font-bold text-white shadow-glow transition hover:bg-brand-800">
        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
        Catat transaksi
    </a>
@endsection

@section('content')
@use('App\Support\Money')
@php
    $tone = [
        'ok'   => ['ring' => '#14b88f', 'pill' => 'bg-brand-100 text-brand-800', 'label' => 'Aman'],
        'warn' => ['ring' => '#f59e0b', 'pill' => 'bg-amber-100 text-amber-800', 'label' => 'Hati-hati'],
        'over' => ['ring' => '#f43f5e', 'pill' => 'bg-rose-100 text-rose-800', 'label' => 'Terlampaui'],
        'none' => ['ring' => '#cbd5e1', 'pill' => 'bg-slate-100 text-slate-600', 'label' => 'Belum diatur'],
    ][$budget['level']];
    $circ = 2 * M_PI * 54;
    $dash = $circ * min(100, $budget['percent']) / 100;
@endphp

{{-- Baris 1: saldo + anggaran --}}
<section class="grid gap-6 lg:grid-cols-3">
    <div class="rise relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-900 via-brand-800 to-brand-600 p-7 text-white shadow-glow lg:col-span-2 lg:p-9">
        <div class="bg-grid absolute inset-0"></div>
        <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-amber-400/90"></div>
        <div class="absolute -bottom-24 right-24 h-56 w-56 rounded-full bg-brand-300/20 blur-2xl"></div>

        <div class="relative">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-brand-200">Total saldo</p>
            <p class="num mt-3 text-5xl font-extrabold sm:text-6xl">{{ Money::rp($balance) }}</p>
            <p class="mt-2 text-sm text-brand-100/80">
                Bulan ini
                <span class="font-bold {{ $month['in'] - $month['out'] >= 0 ? 'text-brand-200' : 'text-rose-200' }}">
                    {{ $month['in'] - $month['out'] >= 0 ? '+' : '−' }}{{ Money::rp(abs($month['in'] - $month['out'])) }}
                </span>
                dibanding pemasukan.
            </p>

            <div class="mt-9 grid grid-cols-3 gap-3 sm:gap-4">
                @foreach ([['Pemasukan', $month['in'], '↓'], ['Pengeluaran', $month['out'], '↑'], ['Tabungan', $saved_total, '◎']] as [$label, $value, $mark])
                    <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15 backdrop-blur">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-brand-100/80">{{ $mark }} {{ $label }}</p>
                        <p class="num mt-1.5 text-lg font-bold sm:text-xl">{{ Money::short($value) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Anggaran --}}
    <div class="rise-2 rounded-3xl bg-white p-7 shadow-card ring-1 ring-slate-100" x-data="{ edit: false }">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-bold uppercase tracking-widest text-slate-500">Anggaran bulan ini</h2>
            <span class="rounded-full px-3 py-1 text-xs font-bold {{ $tone['pill'] }}">{{ $tone['label'] }}</span>
        </div>

        <div class="mt-5 flex items-center gap-6">
            <div class="relative h-32 w-32 shrink-0">
                <svg viewBox="0 0 120 120" class="h-32 w-32 -rotate-90">
                    <circle cx="60" cy="60" r="54" fill="none" stroke="#f1f5f9" stroke-width="12"/>
                    <circle cx="60" cy="60" r="54" fill="none" stroke="{{ $tone['ring'] }}" stroke-width="12" stroke-linecap="round"
                            stroke-dasharray="{{ round($dash, 1) }} {{ round($circ, 1) }}"/>
                </svg>
                <div class="absolute inset-0 grid place-items-center text-center">
                    <div>
                        <p class="num text-3xl font-extrabold text-slate-900">{{ $budget['percent'] }}<span class="text-base text-slate-400">%</span></p>
                        <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">terpakai</p>
                    </div>
                </div>
            </div>
            <dl class="min-w-0 space-y-3 text-sm">
                <div><dt class="text-xs text-slate-400">Batas</dt><dd class="num font-bold text-slate-900">{{ Money::rp($budget['limit']) }}</dd></div>
                <div><dt class="text-xs text-slate-400">Terpakai</dt><dd class="num font-bold text-slate-900">{{ Money::rp($budget['used']) }}</dd></div>
                <div>
                    <dt class="text-xs text-slate-400">{{ $budget['level'] === 'over' ? 'Kelebihan' : 'Sisa' }}</dt>
                    <dd class="num font-bold {{ $budget['level'] === 'over' ? 'text-rose-600' : 'text-brand-700' }}">
                        {{ Money::rp($budget['level'] === 'over' ? $budget['over'] : $budget['remaining']) }}
                    </dd>
                </div>
            </dl>
        </div>

        @if ($budget['level'] === 'warn' || $budget['level'] === 'over')
            <div class="mt-5 rounded-2xl p-3.5 text-xs font-medium {{ $budget['level'] === 'over' ? 'bg-rose-50 text-rose-800' : 'bg-amber-50 text-amber-800' }}">
                {{ $budget['level'] === 'over'
                    ? 'Anggaran terlampaui ' . Money::rp($budget['over']) . '. Tahan pengeluaran non-esensial.'
                    : 'Pemakaian sudah ' . $budget['percent'] . '%. Sisa ' . $budget['days_left'] . ' hari, batas aman sekitar ' . Money::rp($budget['safe_daily']) . ' per hari.' }}
            </div>
        @elseif ($budget['level'] === 'ok')
            <p class="mt-5 rounded-2xl bg-brand-50 p-3.5 text-xs font-medium text-brand-800">
                Batas aman sekitar {{ Money::rp($budget['safe_daily']) }} per hari untuk {{ $budget['days_left'] }} hari ke depan.
            </p>
        @endif

        <button @click="edit = !edit" class="mt-4 text-xs font-bold text-brand-700 hover:underline" x-text="edit ? 'Tutup' : 'Atur anggaran'"></button>
        <form x-show="edit" x-cloak x-transition method="POST" action="{{ route('budget.update') }}" class="mt-3 flex gap-2">
            @csrf @method('PUT')
            <input type="number" name="limit_amount" min="1" step="1000" value="{{ (int) $budget['limit'] ?: '' }}" placeholder="700000"
                   class="w-full rounded-xl border-0 bg-slate-50 px-3 py-2.5 text-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-brand-500">
            <button class="rounded-xl bg-brand-900 px-4 text-sm font-bold text-white">Simpan</button>
        </form>
    </div>
</section>

{{-- Baris 2: KPI --}}
<div class="mt-8 flex items-center justify-between">
    <h2 class="text-lg font-extrabold tracking-tight text-slate-900">Ringkasan <span class="text-sm font-semibold text-slate-400">{{ $summary['label'] }}</span></h2>
    <div class="inline-flex rounded-xl bg-slate-100 p-1 text-xs font-bold">
                <a href="{{ route('dashboard', ['period' => 'week']) }}" class="rounded-lg px-3 py-1.5 {{ $period === 'week' ? 'bg-white text-slate-900 shadow' : 'text-slate-500' }}">Mingguan</a>
                <a href="{{ route('dashboard', ['period' => 'month']) }}" class="rounded-lg px-3 py-1.5 {{ $period === 'month' ? 'bg-white text-slate-900 shadow' : 'text-slate-500' }}">Bulanan</a>
            </div>
</div>
<section class="rise-2 mt-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
    @php
        $kpis = [
            ['Rata-rata harian', Money::rp($summary['avg_daily']), $summary['label'], 'bg-amber-100 text-amber-700', 'M12 6v6l4 2'],
            ['Pemasukan', Money::rp($summary['in']), $summary['label'], 'bg-brand-100 text-brand-700', 'M12 19V5m0 0l-6 6m6-6l6 6'],
            ['Pengeluaran', Money::rp($summary['out']), $summary['label'], 'bg-rose-100 text-rose-700', 'M12 5v14m0 0l-6-6m6 6l6-6'],
            ['Selisih bersih', ($summary['net'] < 0 ? '−' : '+') . Money::rp(abs($summary['net'])), $summary['label'], 'bg-sky-100 text-sky-700', 'M4 12h16'],
        ];
    @endphp
    @foreach ($kpis as [$label, $value, $sub, $chip, $icon])
        <div class="rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-100">
            <span class="grid h-9 w-9 place-items-center rounded-xl {{ $chip }}">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
            </span>
            <p class="mt-4 text-xs font-semibold text-slate-400">{{ $label }}</p>
            <p class="num mt-1 text-xl font-extrabold text-slate-900">{{ $value }}</p>
            <p class="mt-0.5 text-[11px] text-slate-400">{{ $sub }}</p>
        </div>
    @endforeach
</section>

{{-- Baris 3: grafik --}}
<section class="rise-3 mt-6 grid gap-6 lg:grid-cols-3">
    <div class="rounded-3xl bg-white p-7 shadow-card ring-1 ring-slate-100 lg:col-span-2">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-extrabold tracking-tight text-slate-900">Arus kas 6 bulan</h2>
                <p class="text-sm text-slate-500">Pemasukan dibanding pengeluaran per bulan.</p>
            </div>
        </div>
        <div class="mt-5 h-72"><canvas id="cashflow"></canvas></div>
    </div>

    <div class="rounded-3xl bg-white p-7 shadow-card ring-1 ring-slate-100">
        <h2 class="text-lg font-extrabold tracking-tight text-slate-900">Ke mana uangmu pergi</h2>
        <p class="text-sm text-slate-500">Komposisi pengeluaran bulan ini.</p>
        @if (count($breakdown['rows']))
            <div class="relative mx-auto mt-4 h-44 w-44">
                <canvas id="donut"></canvas>
                <div class="pointer-events-none absolute inset-0 grid place-items-center text-center">
                    <div><p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Total</p>
                    <p class="num text-lg font-extrabold">{{ Money::short($breakdown['sum']) }}</p></div>
                </div>
            </div>
            <ul class="mt-5 space-y-2.5">
                @foreach (array_slice($breakdown['rows'], 0, 5) as $row)
                    <li class="flex items-center gap-3 text-sm">
                        <span class="h-2.5 w-2.5 rounded-full" style="background: {{ $row['color'] }}"></span>
                        <span class="flex-1 font-medium text-slate-700">{{ $row['icon'] }} {{ $row['name'] }}</span>
                        <span class="num font-semibold text-slate-900">{{ Money::short($row['total']) }}</span>
                        <span class="w-9 text-right text-xs text-slate-400">{{ $row['share'] }}%</span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="mt-10 text-center text-sm text-slate-400">Belum ada pengeluaran bulan ini.</p>
        @endif
    </div>
</section>

{{-- Baris 4: transaksi terbaru --}}
<section class="mt-6 rounded-3xl bg-white p-7 shadow-card ring-1 ring-slate-100">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-extrabold tracking-tight text-slate-900">Transaksi terbaru</h2>
            <p class="text-sm text-slate-500">Enam catatan terakhir.</p>
        </div>
        <a href="{{ route('transactions.index') }}" class="text-sm font-bold text-brand-700 hover:underline">Lihat semua →</a>
    </div>
    <ul class="mt-4 divide-y divide-slate-100">
        @forelse ($recent as $t)
            <li class="flex items-center gap-4 py-3.5">
                <span class="grid h-11 w-11 place-items-center rounded-2xl text-xl" style="background: {{ $t->category->color }}22">{{ $t->category->icon }}</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-bold text-slate-900">{{ $t->note ?: $t->category->name }}</p>
                    <p class="text-xs text-slate-400">{{ $t->category->name }} · {{ $t->date_label }}@if ($t->source !== 'manual') · <span class="font-semibold text-brand-600">{{ $t->source_label }}</span>@endif</p>
                </div>
                <p class="num text-sm font-extrabold {{ $t->type === 'in' ? 'text-brand-600' : 'text-slate-900' }}">
                    {{ $t->type === 'in' ? '+' : '−' }}{{ Money::rp($t->amount) }}
                </p>
            </li>
        @empty
            <li class="py-10 text-center text-sm text-slate-400">Belum ada transaksi. Yuk catat yang pertama!</li>
        @endforelse
    </ul>
</section>
@endsection

@push('scripts')
<script>
    const fmt = (v) => 'Rp ' + new Intl.NumberFormat('id-ID').format(v);
    Chart.defaults.font.family = '"Plus Jakarta Sans", system-ui, sans-serif';
    Chart.defaults.color = '#94a3b8';

    const trend = @json($trend);
    new Chart(document.getElementById('cashflow'), {
        type: 'bar',
        data: {
            labels: trend.labels,
            datasets: [
                { label: 'Pemasukan', data: trend.income, backgroundColor: '#14b88f', borderRadius: 8, maxBarThickness: 26 },
                { label: 'Pengeluaran', data: trend.expense, backgroundColor: '#f8b84e', borderRadius: 8, maxBarThickness: 26 },
            ],
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8, padding: 18 } },
                       tooltip: { callbacks: { label: (c) => ' ' + c.dataset.label + ': ' + fmt(c.parsed.y) } } },
            scales: {
                x: { grid: { display: false }, border: { display: false } },
                y: { border: { display: false }, grid: { color: '#f1f5f9' }, ticks: { callback: (v) => v >= 1e6 ? (v / 1e6) + ' jt' : (v / 1e3) + ' rb' } },
            },
        },
    });

    const breakdown = @json($breakdown);
    const donut = document.getElementById('donut');
    if (donut) {
        new Chart(donut, {
            type: 'doughnut',
            data: { labels: breakdown.labels, datasets: [{ data: breakdown.values, backgroundColor: breakdown.colors, borderWidth: 3, borderColor: '#fff' }] },
            options: { cutout: '72%', plugins: { legend: { display: false }, tooltip: { callbacks: { label: (c) => ' ' + c.label + ': ' + fmt(c.parsed) } } } },
        });
    }
</script>
@endpush
