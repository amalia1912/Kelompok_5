@extends('layouts.app')
@section('title', 'Pengguna')
@section('eyebrow', 'Panel admin')
@section('heading', 'Pengguna')
@section('subheading', 'Kelola paket dan status akun. Yang terlihat hanya data akun dan jumlah transaksi, bukan isinya.')

@section('content')
<section class="rise rounded-3xl bg-white p-6 shadow-card ring-1 ring-slate-100">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.users') }}" class="flex flex-1 gap-2 sm:max-w-sm">
            <input name="q" value="{{ $q }}" placeholder="Cari nama atau email" class="w-full rounded-xl border-0 bg-slate-50 px-4 py-2.5 text-sm ring-1 ring-slate-200 focus:ring-2 focus:ring-brand-500">
            <button class="rounded-xl bg-brand-900 px-4 text-sm font-bold text-white">Cari</button>
        </form>
        <div class="inline-flex rounded-xl bg-slate-100 p-1 text-xs font-bold">
            @foreach ([[null, 'Semua'], ['premium', 'Premium'], ['free', 'Gratis']] as [$val, $label])
                <a href="{{ route('admin.users', ['plan' => $val, 'q' => $q ?: null]) }}" class="rounded-lg px-3 py-1.5 {{ $plan === $val ? 'bg-white text-slate-900 shadow' : 'text-slate-500' }}">{{ $label }}</a>
            @endforeach
        </div>
    </div>

    <div class="mt-4 overflow-x-auto">
        <table class="w-full min-w-[820px] text-left text-sm">
            <thead class="text-xs font-bold uppercase tracking-wider text-slate-400">
                <tr><th class="py-3 pr-3">Pengguna</th><th class="px-3">Paket</th><th class="px-3">Bergabung</th><th class="px-3 text-right">Transaksi</th><th class="px-3">Status</th><th class="pl-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($users as $u)
                    <tr>
                        <td class="py-3.5 pr-3">
                            <div class="flex items-center gap-3">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-brand-100 text-xs font-bold text-brand-800">{{ $u->initials }}</span>
                                <div class="min-w-0"><p class="truncate font-bold text-slate-900">{{ $u->name }}</p><p class="truncate text-xs text-slate-400">{{ $u->email }}</p></div>
                            </div>
                        </td>
                        <td class="px-3">
                            @if ($u->is_premium)
                                <span class="rounded-full bg-amber-100 px-2.5 py-1 text-[11px] font-bold text-amber-800">Premium</span>
                                <p class="mt-1 text-[11px] text-slate-400">sampai {{ $u->premium_until_label }}</p>
                            @else
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-bold text-slate-600">Gratis</span>
                            @endif
                        </td>
                        <td class="px-3 text-slate-500">{{ $u->joined_label }}</td>
                        <td class="num px-3 text-right font-semibold text-slate-700">{{ $u->transactions_count }}</td>
                        <td class="px-3">
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold {{ $u->is_active ? 'text-brand-700' : 'text-rose-600' }}">
                                <span class="h-2 w-2 rounded-full {{ $u->is_active ? 'bg-brand-500' : 'bg-rose-500' }}"></span>{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="pl-3">
                            <div class="flex justify-end gap-1.5">
                                <form method="POST" action="{{ route('admin.users.premium', $u->id) }}">@csrf
                                    <button class="rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-800 ring-1 ring-amber-200 hover:bg-amber-100">+1 bln Premium</button>
                                </form>
                                @if ($u->is_premium)
                                    <form method="POST" action="{{ route('admin.users.revoke', $u->id) }}" onsubmit="return confirm('Cabut Premium pengguna ini?')">@csrf @method('DELETE')
                                        <button class="rounded-lg bg-slate-50 px-3 py-1.5 text-xs font-bold text-slate-600 ring-1 ring-slate-200 hover:bg-slate-100">Cabut</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.users.active', $u->id) }}" onsubmit="return confirm('Ubah status akun ini?')">@csrf @method('PATCH')
                                    <button class="rounded-lg px-3 py-1.5 text-xs font-bold ring-1 {{ $u->is_active ? 'bg-rose-50 text-rose-700 ring-rose-200 hover:bg-rose-100' : 'bg-brand-50 text-brand-800 ring-brand-200 hover:bg-brand-100' }}">{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-12 text-center text-slate-400">Tidak ada pengguna yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
