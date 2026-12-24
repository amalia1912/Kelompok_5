@extends('layouts.base')
@section('title', 'Atur uang saku tanpa pusing')

@section('body')
@php
    $loggedIn = auth()->check();
    $features = [
        ['⚡', 'Catat dalam 15 detik', 'Nominal besar, tombol cepat, kategori sekali tap. Tidak ada formulir panjang.', 'bg-amber-100'],
        ['🎯', 'Anggaran yang menegur', 'Atur batas bulanan. Kantongku memperingatkan di 80% dan 100%, plus batas aman per hari.', 'bg-brand-100'],
        ['🧴', 'Daftar kebutuhan pintar', 'Bandingkan belanjaan dengan sisa anggaran. Klik “sudah dibeli”, otomatis tercatat.', 'bg-sky-100'],
        ['🧺', 'Laundry tanpa hitung manual', 'Masukkan berat dan harga per kg. Total, riwayat, dan rata-rata bulanan terhitung sendiri.', 'bg-cyan-100'],
        ['🏁', 'Target tabungan', 'Tetapkan tujuan, setor sedikit demi sedikit, dan lihat progresnya naik.', 'bg-rose-100'],
        ['📊', 'Grafik yang mudah dibaca', 'Arus kas 6 bulan dan komposisi pengeluaran. Langsung tahu uangmu bocor di mana.', 'bg-violet-100'],
    ];
    $tabs = [
        ['beranda', 'Beranda', 'dashboard_top', 'Saldo, anggaran, dan peringatan dalam satu layar.'],
        ['transaksi', 'Catat cepat', 'transaksi', 'Pilih kategori, tap nominal cepat, simpan.'],
        ['kebutuhan', 'Kebutuhan & laundry', 'kebutuhan', 'Belanja dan laundry otomatis jadi pengeluaran.'],
        ['target', 'Target & Premium', 'target_premium', 'Target tanpa batas, tantangan mingguan, pengingat setoran.'],
    ];
    $faq = [
        ['Apakah Kantongku benar-benar gratis?', 'Ya. Mencatat transaksi, anggaran, kebutuhan, laundry, dan 1 target tabungan gratis selamanya. Premium (Rp 12.000 per bulan) menambah target tanpa batas, pengingat setoran, tantangan mingguan, dan ekspor laporan.'],
        ['Harus pasang aplikasi?', 'Tidak. Kantongku berjalan di browser, di HP maupun laptop. Tampilannya menyesuaikan layar.'],
        ['Bagaimana cara bayar Premium?', 'Lewat Midtrans: bisa DANA, GoPay, ShopeePay, OVO, QRIS, atau Virtual Account. Premium aktif otomatis setelah pembayaran berhasil.'],
        ['Apakah data keuanganku aman?', 'Setiap pengguna hanya bisa melihat datanya sendiri, kata sandi disimpan terenkripsi, dan Kantongku tidak meminta akses ke rekening atau dompet digitalmu.'],
        ['Apakah terhubung ke bank atau e-wallet?', 'Belum. Kamu mencatat sendiri, dan itu disengaja: lebih cepat dan kamu jadi sadar setiap pengeluaran.'],
    ];
@endphp

{{-- Navigasi --}}
<header class="fixed inset-x-0 top-0 z-50 border-b border-white/10 bg-brand-950/80 backdrop-blur-xl" x-data="{ open: false }">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-3.5 sm:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-white">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-amber-300 to-amber-500 text-brand-950">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8a3 3 0 013-3h10a3 3 0 013 3v9a3 3 0 01-3 3H7a3 3 0 01-3-3V8z"/><path d="M16 12h4v4h-4a2 2 0 010-4z"/></svg>
            </span>
            <span class="text-lg font-extrabold tracking-tight">Kantongku</span>
        </a>
        <nav class="hidden items-center gap-8 text-sm font-semibold text-brand-100/80 md:flex">
            <a href="#fitur" class="hover:text-white">Fitur</a>
            <a href="#tampilan" class="hover:text-white">Tampilan</a>
            <a href="#harga" class="hover:text-white">Harga</a>
            <a href="#faq" class="hover:text-white">FAQ</a>
        </nav>
        <div class="flex items-center gap-2">
            @if ($loggedIn)
                <a href="{{ route('dashboard') }}" class="rounded-xl bg-amber-400 px-5 py-2.5 text-sm font-extrabold text-brand-950 hover:bg-amber-300">Buka aplikasi</a>
            @else
                <a href="{{ route('login') }}" class="hidden rounded-xl px-4 py-2.5 text-sm font-bold text-white hover:bg-white/10 sm:block">Masuk</a>
                <a href="{{ route('register') }}" class="rounded-xl bg-amber-400 px-5 py-2.5 text-sm font-extrabold text-brand-950 shadow-lg shadow-amber-500/20 hover:bg-amber-300">Daftar gratis</a>
            @endif
        </div>
    </div>
</header>

{{-- Hero --}}
<section class="relative overflow-hidden bg-gradient-to-br from-brand-950 via-brand-900 to-brand-800 pb-24 pt-32 text-white sm:pt-40">
    <div class="bg-grid absolute inset-0"></div>
    <div class="absolute -right-32 -top-32 h-[28rem] w-[28rem] rounded-full bg-amber-400/90"></div>
    <div class="absolute -bottom-40 -left-24 h-[30rem] w-[30rem] rounded-full bg-brand-400/20 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-5 sm:px-8 lg:grid-cols-[1.05fr_1fr]">
        <div class="rise">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-xs font-bold uppercase tracking-[0.18em] text-brand-100 ring-1 ring-white/15">
                <span class="h-2 w-2 rounded-full bg-amber-300"></span> Untuk mahasiswa dan anak kos
            </span>
            <h1 class="mt-6 text-5xl font-extrabold leading-[1.04] tracking-tight sm:text-6xl lg:text-[4.25rem]">
                Tahu ke mana uangmu pergi, <span class="text-amber-300">sebelum habis.</span>
            </h1>
            <p class="mt-6 max-w-xl text-lg leading-relaxed text-brand-100/85">
                Kantongku membantu kamu mencatat pengeluaran harian, menjaga anggaran bulanan, dan menabung untuk hal yang kamu mau. Langsung dari browser, tanpa ribet.
            </p>
            <div class="mt-9 flex flex-wrap items-center gap-4">
                <a href="{{ $loggedIn ? route('dashboard') : route('register') }}" class="rounded-2xl bg-amber-400 px-8 py-4 text-base font-extrabold text-brand-950 shadow-xl shadow-amber-500/25 transition hover:-translate-y-0.5 hover:bg-amber-300">
                    {{ $loggedIn ? 'Buka aplikasi' : 'Mulai gratis' }}
                </a>
                <a href="#tampilan" class="rounded-2xl bg-white/10 px-8 py-4 text-base font-bold text-white ring-1 ring-white/20 transition hover:bg-white/15">Lihat tampilannya</a>
            </div>
            <ul class="mt-10 flex flex-wrap gap-x-8 gap-y-3 text-sm font-medium text-brand-100/80">
                @foreach (['Gratis selamanya untuk fitur inti', 'Tanpa kartu kredit', 'Bisa di HP dan laptop'] as $t)
                    <li class="flex items-center gap-2"><span class="grid h-5 w-5 place-items-center rounded-full bg-brand-500 text-[11px] font-bold text-white">✓</span>{{ $t }}</li>
                @endforeach
            </ul>
        </div>

        <div class="rise-2 relative">
            <div class="overflow-hidden rounded-2xl bg-slate-900 p-1.5 shadow-2xl shadow-black/40 ring-1 ring-white/20 lg:rotate-1">
                <div class="flex items-center gap-1.5 px-3 py-2">
                    <span class="h-2.5 w-2.5 rounded-full bg-rose-400"></span><span class="h-2.5 w-2.5 rounded-full bg-amber-300"></span><span class="h-2.5 w-2.5 rounded-full bg-brand-400"></span>
                    <span class="ml-3 rounded-md bg-white/10 px-3 py-0.5 text-[10px] text-slate-400">kantongku.app/dashboard</span>
                </div>
                <img src="{{ asset('img/dashboard_top.jpg') }}" alt="Beranda Kantongku" class="w-full rounded-lg">
            </div>
            <div class="absolute -left-6 bottom-10 hidden rounded-2xl bg-white p-4 shadow-2xl sm:block">
                <p class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Peringatan anggaran</p>
                <p class="mt-1 text-sm font-extrabold text-slate-900">Pemakaian sudah 87%</p>
                <p class="text-xs text-slate-500">Batas aman Rp 7.667 per hari</p>
            </div>
            <div class="absolute -right-3 -top-5 hidden rounded-2xl bg-brand-500 px-5 py-3 text-white shadow-2xl sm:block">
                <p class="text-[11px] font-bold uppercase tracking-wider text-brand-100">Catat</p>
                <p class="text-xl font-extrabold">&lt; 15 detik</p>
            </div>
        </div>
    </div>
</section>

{{-- Angka --}}
<section class="relative -mt-10 px-5 sm:px-8">
    <div class="mx-auto grid max-w-5xl grid-cols-2 gap-px overflow-hidden rounded-3xl bg-slate-200 shadow-card ring-1 ring-slate-200 md:grid-cols-4">
        @foreach ([['Rp 0', 'biaya untuk mulai'], ['80% · 100%', 'peringatan anggaran'], ['1 klik', 'kebutuhan jadi pengeluaran'], ['6 bulan', 'grafik arus kas']] as [$a, $b])
            <div class="bg-white px-6 py-7 text-center"><p class="num text-2xl font-extrabold text-brand-800 sm:text-3xl">{{ $a }}</p><p class="mt-1 text-xs font-medium text-slate-500">{{ $b }}</p></div>
        @endforeach
    </div>
</section>

{{-- Masalah --}}
<section class="mx-auto max-w-7xl px-5 py-24 sm:px-8">
    <div class="mx-auto max-w-2xl text-center">
        <p class="text-xs font-bold uppercase tracking-[0.22em] text-brand-600">Kenapa Kantongku</p>
        <h2 class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900">Uang saku cukup, kalau kamu tahu ke mana perginya.</h2>
    </div>
    <div class="mt-14 grid gap-6 md:grid-cols-3">
        @foreach ([['“Tiba-tiba sudah tanggal 20 dan saldo tinggal sedikit.”', 'Tanpa batas anggaran, pengeluaran kecil menumpuk diam-diam. Kantongku menegurmu sebelum terlambat.'], ['“Males nyatet, ribet.”', 'Kebanyakan aplikasi terlalu panjang. Di sini cukup nominal, kategori, simpan.'], ['“Belanja bulanan sama laundry kelupaan dicatat.”', 'Tandai dibeli atau catat laundry sekali, otomatis jadi pengeluaran. Tidak perlu input dua kali.']] as [$q, $a])
            <div class="rounded-3xl bg-white p-8 shadow-card ring-1 ring-slate-100">
                <p class="text-lg font-extrabold leading-snug text-slate-900">{{ $q }}</p>
                <p class="mt-3 text-sm leading-relaxed text-slate-500">{{ $a }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Fitur --}}
<section id="fitur" class="bg-slate-100/70 py-24">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-brand-600">Fitur</p>
            <h2 class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900">Semua yang kamu perlu, tidak lebih.</h2>
        </div>
        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($features as [$icon, $title, $desc, $bg])
                <div class="group rounded-3xl bg-white p-7 shadow-card ring-1 ring-slate-100 transition hover:-translate-y-1 hover:shadow-xl">
                    <span class="grid h-14 w-14 place-items-center rounded-2xl text-2xl {{ $bg }}">{{ $icon }}</span>
                    <h3 class="mt-5 text-lg font-extrabold tracking-tight text-slate-900">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Tampilan --}}
<section id="tampilan" class="mx-auto max-w-7xl px-5 py-24 sm:px-8" x-data="{ tab: 'beranda' }">
    <div class="mx-auto max-w-2xl text-center">
        <p class="text-xs font-bold uppercase tracking-[0.22em] text-brand-600">Tampilan</p>
        <h2 class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900">Rapi, cepat, dan enak dilihat.</h2>
    </div>
    <div class="mt-10 flex flex-wrap justify-center gap-2">
        @foreach ($tabs as [$key, $label])
            <button @click="tab = '{{ $key }}'" :class="tab === '{{ $key }}' ? 'bg-brand-900 text-white shadow-lg' : 'bg-white text-slate-600 ring-1 ring-slate-200 hover:ring-brand-300'" class="rounded-full px-5 py-2.5 text-sm font-bold transition">{{ $label }}</button>
        @endforeach
    </div>
    <div class="mx-auto mt-8 max-w-5xl">
        @foreach ($tabs as [$key, $label, $img, $caption])
            <div x-show="tab === '{{ $key }}'" @if ($key !== 'beranda') x-cloak @endif x-transition.opacity>
                <div class="overflow-hidden rounded-2xl bg-slate-900 p-1.5 shadow-2xl shadow-slate-900/20 ring-1 ring-slate-900/10">
                    <div class="flex items-center gap-1.5 px-3 py-2"><span class="h-2.5 w-2.5 rounded-full bg-rose-400"></span><span class="h-2.5 w-2.5 rounded-full bg-amber-300"></span><span class="h-2.5 w-2.5 rounded-full bg-brand-400"></span></div>
                    <img src="{{ asset('img/' . $img . '.jpg') }}" alt="{{ $label }}" class="w-full rounded-lg">
                </div>
                <p class="mt-5 text-center text-sm font-medium text-slate-500">{{ $caption }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Persona --}}
<section class="bg-brand-950 py-24 text-white">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-amber-300">Dibuat untuk</p>
            <h2 class="mt-3 text-4xl font-extrabold tracking-tight">Dua tipe pengguna, satu aplikasi.</h2>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-2">
            <div class="rounded-3xl bg-white/5 p-8 ring-1 ring-white/10">
                <span class="rounded-full bg-brand-500/20 px-3 py-1 text-xs font-bold text-brand-200">Gratis</span>
                <h3 class="mt-4 text-2xl font-extrabold">Chila, mahasiswa baru</h3>
                <p class="mt-3 text-sm leading-relaxed text-brand-100/80">Uang saku Rp 700.000 sebulan dan sering habis sebelum akhir bulan. Cukup butuh catatan cepat, anggaran, dan satu target dana darurat.</p>
            </div>
            <div class="rounded-3xl bg-gradient-to-br from-amber-300/20 to-amber-500/10 p-8 ring-1 ring-amber-300/30">
                <span class="rounded-full bg-amber-400 px-3 py-1 text-xs font-extrabold text-brand-950">Premium</span>
                <h3 class="mt-4 text-2xl font-extrabold">Nabila, semester akhir yang jualan online</h3>
                <p class="mt-3 text-sm leading-relaxed text-brand-100/80">Penghasilan tidak tetap dan banyak tujuan: modal laptop, liburan. Butuh target tanpa batas, tantangan menabung, dan laporan bulanan.</p>
            </div>
        </div>
    </div>
</section>

{{-- Harga --}}
<section id="harga" class="mx-auto max-w-7xl px-5 py-24 sm:px-8">
    <div class="mx-auto max-w-2xl text-center">
        <p class="text-xs font-bold uppercase tracking-[0.22em] text-brand-600">Harga</p>
        <h2 class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900">Mulai gratis. Upgrade kalau perlu.</h2>
    </div>
    <div class="mx-auto mt-14 grid max-w-4xl gap-6 md:grid-cols-2">
        <div class="rounded-3xl bg-white p-9 shadow-card ring-1 ring-slate-100">
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Gratis</p>
            <p class="num mt-3 text-5xl font-extrabold text-slate-900">Rp 0</p>
            <p class="text-sm text-slate-400">selamanya</p>
            <ul class="mt-8 space-y-3.5 text-sm text-slate-700">
                @foreach (['Catat pemasukan dan pengeluaran', 'Anggaran dengan peringatan 80% dan 100%', 'Daftar kebutuhan dan laundry otomatis', 'Ringkasan mingguan dan bulanan', '1 target tabungan'] as $f)
                    <li class="flex gap-3"><span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-slate-100 text-[11px] font-bold text-slate-500">✓</span>{{ $f }}</li>
                @endforeach
            </ul>
            <a href="{{ route('register') }}" class="mt-9 block rounded-xl bg-slate-900 py-3.5 text-center text-sm font-bold text-white hover:bg-slate-800">Daftar gratis</a>
        </div>
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-950 via-brand-900 to-brand-700 p-9 text-white shadow-glow">
            <div class="absolute -right-12 -top-12 h-44 w-44 rounded-full bg-amber-400/90"></div>
            <div class="relative">
                <p class="text-xs font-bold uppercase tracking-widest text-amber-300">Premium</p>
                <p class="num mt-3 text-5xl font-extrabold">Rp 12.000</p>
                <p class="text-sm text-brand-200">per bulan</p>
                <ul class="mt-8 space-y-3.5 text-sm">
                    @foreach (['Semua fitur Gratis', 'Target tabungan tanpa batas', 'Pengingat setoran mingguan atau bulanan', 'Tantangan menabung 4 minggu', 'Ekspor laporan bulanan (CSV)'] as $f)
                        <li class="flex gap-3"><span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-amber-400 text-[11px] font-extrabold text-brand-950">✓</span>{{ $f }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('register') }}" class="mt-9 block rounded-xl bg-amber-400 py-3.5 text-center text-sm font-extrabold text-brand-950 hover:bg-amber-300">Coba Kantongku, upgrade nanti</a>
                <div class="mt-5 flex flex-wrap justify-center gap-2 text-[11px] font-bold text-brand-100">
                    @foreach (['DANA', 'GoPay', 'ShopeePay', 'OVO', 'QRIS', 'Virtual Account'] as $m)
                        <span class="rounded-full bg-white/10 px-3 py-1 ring-1 ring-white/15">{{ $m }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FAQ --}}
<section id="faq" class="bg-slate-100/70 py-24">
    <div class="mx-auto max-w-3xl px-5 sm:px-8">
        <h2 class="text-center text-4xl font-extrabold tracking-tight text-slate-900">Pertanyaan umum</h2>
        <div class="mt-12 space-y-3" x-data="{ open: 1 }">
            @foreach ($faq as $i => [$q, $a])
                <div class="rounded-2xl bg-white shadow-card ring-1 ring-slate-100">
                    <button @click="open = open === {{ $i + 1 }} ? 0 : {{ $i + 1 }}" class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left">
                        <span class="text-base font-bold text-slate-900">{{ $q }}</span>
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-brand-100 text-lg font-bold text-brand-700" x-text="open === {{ $i + 1 }} ? '−' : '+'"></span>
                    </button>
                    <p x-show="open === {{ $i + 1 }}" @if ($i !== 0) x-cloak @endif x-transition class="px-6 pb-5 text-sm leading-relaxed text-slate-500">{{ $a }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA + footer --}}
<section class="px-5 py-24 sm:px-8">
    <div class="relative mx-auto max-w-5xl overflow-hidden rounded-[2rem] bg-gradient-to-br from-brand-900 to-brand-600 px-8 py-16 text-center text-white shadow-glow">
        <div class="bg-grid absolute inset-0"></div>
        <div class="absolute -right-10 -top-10 h-44 w-44 rounded-full bg-amber-400/90"></div>
        <div class="relative">
            <h2 class="text-4xl font-extrabold tracking-tight sm:text-5xl">Mulai atur uangmu hari ini.</h2>
            <p class="mx-auto mt-4 max-w-xl text-brand-100/85">Daftar dalam satu menit. Catat transaksi pertamamu sebelum kopi habis.</p>
            <a href="{{ $loggedIn ? route('dashboard') : route('register') }}" class="mt-8 inline-flex rounded-2xl bg-amber-400 px-9 py-4 text-base font-extrabold text-brand-950 shadow-xl hover:bg-amber-300">{{ $loggedIn ? 'Buka aplikasi' : 'Daftar gratis' }}</a>
        </div>
    </div>
</section>

<footer class="border-t border-slate-200 bg-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-4 px-5 py-8 text-sm text-slate-500 sm:px-8">
        <span class="font-extrabold text-slate-900">Kantongku</span>
        <span>TI23C · Kelompok 5</span>
    </div>
</footer>
@endsection
