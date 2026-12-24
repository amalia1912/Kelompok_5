@extends('layouts.app')
@section('title', 'Pembayaran')
@section('eyebrow', 'Panel admin')
@section('heading', 'Pembayaran')
@section('subheading', 'Semua transaksi Premium dari Midtrans beserta statusnya.')

@section('actions')
    <a href="{{ route('admin.payments.export') }}" class="rounded-xl bg-amber-400 px-5 py-3 text-sm font-bold text-brand-950 shadow hover:bg-amber-300">Ekspor CSV</a>
@endsection

@section('content')
@use('App\Support\Money')
@php $pill = ['paid' => 'bg-brand-100 text-brand-800', 'pending' => 'bg-amber-100 text-amber-800', 'failed' => 'bg-rose-100 text-rose-800', 'expired' => 'bg-slate-100 text-slate-600']; @endphp

<section class="rise grid grid-cols-2 gap-4 lg:grid-cols-4">
    <div class="rounded-2xl bg-brand-900 p-5 text-white shadow-glow"><p class="text-xs font-semibold text-brand-200">Total pendapatan</p><p class="num mt-1 text-2xl font-extrabold">{{ Money::rp($sum_paid) }}</p></div>
    <div class="rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-100"><p class="text-xs font-semibold text-slate-400">Berhasil</p><p class="num mt-1 text-2xl font-extrabold text-brand-700">{{ $count['paid'] }}</p></div>
    <div class="rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-100"><p class="text-xs font-semibold text-slate-400">Menunggu</p><p class="num mt-1 text-2xl font-extrabold text-amber-600">{{ $count['pending'] }}</p></div>
    <div class="rounded-2xl bg-white p-5 shadow-card ring-1 ring-slate-100"><p class="text-xs font-semibold text-slate-400">Gagal atau kedaluwarsa</p><p class="num mt-1 text-2xl font-extrabold text-rose-600">{{ $count['failed'] }}</p></div>
</section>

<section class="rise-2 mt-6 rounded-3xl bg-white p-6 shadow-card ring-1 ring-slate-100">
    <div class="inline-flex rounded-xl bg-slate-100 p-1 text-xs font-bold">
        @foreach ([[null, 'Semua'], ['paid', 'Berhasil'], ['pending', 'Menunggu'], ['failed', 'Gagal'], ['expired', 'Kedaluwarsa']] as [$val, $label])
            <a href="{{ route('admin.payments', ['status' => $val]) }}" class="rounded-lg px-3 py-1.5 {{ $status === $val ? 'bg-white text-slate-900 shadow' : 'text-slate-500' }}">{{ $label }}</a>
        @endforeach
    </div>
    <div class="mt-4 overflow-x-auto">
        <table class="w-full min-w-[760px] text-left text-sm">
            <thead class="text-xs font-bold uppercase tracking-wider text-slate-400">
                <tr><th class="py-3 pr-3">Order</th><th class="px-3">Pengguna</th><th class="px-3">Metode</th><th class="px-3">Waktu</th><th class="px-3 text-right">Nominal</th><th class="pl-3">Status</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($payments as $p)
                    <tr>
                        <td class="py-3.5 pr-3 font-mono text-xs text-slate-400">{{ $p->order_id }}</td>
                        <td class="px-3"><p class="font-bold text-slate-900">{{ $p->user->name }}</p><p class="text-xs text-slate-400">{{ $p->user->email }}</p></td>
                        <td class="px-3 font-semibold text-slate-700">{{ $p->method_label }}</td>
                        <td class="px-3 text-slate-500">{{ $p->date_label }}</td>
                        <td class="num px-3 text-right font-extrabold text-slate-900">{{ Money::rp($p->amount) }}</td>
                        <td class="pl-3"><span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $pill[$p->status] }}">{{ $p->status_label }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-12 text-center text-slate-400">Belum ada pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
