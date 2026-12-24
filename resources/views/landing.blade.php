@extends('layouts.base')
@section('title', 'Atur uang saku, tahu ke mana perginya')

@section('body')
<style>html { scroll-behavior: smooth; }</style>

{{-- Navigasi --}}
<header x-data="{ open: false }" class="sticky top-0 z-50 border-b border-white/10 bg-brand-950/90 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3 text-white">
            <span class="grid h-10 w-10 place-items-center rounded-2xl bg-gradient-to-br from-amber-300 to-amber-500 text-brand-950">
                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8a3 3 0 013-3h10a3 3 0 013 3v9a3 3 0 01-3 3H7a3 3 0 01-3-3V8z"/><path d="M16 12h4v4h-4a2 2 0 010-4z"/></svg>
            </span>
            <span class="text-lg font-extrabold tracking-tight">Kantongku</span>
        </a>
        <nav class="hidden items-center gap-8 text-sm font-semibold text-brand-100/80 md:flex">
            <a href="#fitur" class="hover:text-white">Fitur</a>
            <a href="#cara" class="hover:text-white">Cara kerja</a>
            <a href="#harga" class="hover:text-white">Harga</a>
            <a href="#faq" class="hover:text-white">FAQ</a>
        </nav>
        <div class="hidden items-center gap-3 md:flex">
            <a href="{{ route('login') }}" class="rounded-xl px-4 py-2.5 text-sm font-bold text-white hover:bg-white/10">Masuk</a>
            <a href="{{ route('register') }}" class="rounded-xl bg-amber-400 px-5 py-2.5 text-sm font-extrabold text-brand-950 shadow-lg shadow-amber-500/20 hover:bg-amber-300">Daftar gratis</a>
        </div>
        <button @click="open = !open" class="rounded-lg p-2 text-white md:hidden" aria-label="Menu">
            <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
    </div>
    <div x-show="open" x-cloak x-transition class="border-t border-white/10 px-5 pb-5 md:hidden">
        <div class="flex flex-col gap-1 pt-3 text-sm font-semibold text-brand-100">
            @foreach ([['#fitur', 'Fitur'], ['#cara', 'Cara kerja'], ['#harga', 'Harga'], ['#faq', 'FAQ']] as [$href, $label])
                <a href="{{ $href }}" @click="open = false" class="rounded-lg px-3 py-2.5 hover:bg-white/10">{{ $label }}</a>
            @endforeach
            <a href="{{ route('login') }}" class="rounded-lg px-3 py-2.5 hover:bg-white/10">Masuk</a>
            <a href="{{ route('register') }}" class="mt-2 rounded-xl bg-amber-400 px-4 py-3 text-center font-extrabold text-brand-950">Daftar gratis</a>
        </div>
    </div>
</header>

{{-- Hero --}}
<section class="relative overflow-hidden bg-gradient-to-br from-brand-950 via-brand-900 to-brand-700 text-white">
    <div class="bg-grid absolute inset-0"></div>
    <div class="absolute -right-32 -top-32 h-[28rem] w-[28rem] rounded-full bg-amber-400/90"></div>
    <div class="absolute -bottom-40 left-1/3 h-96 w-96 rounded-full bg-brand-400/20 blur-3xl"></div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-5 pb-24 pt-16 sm:px-8 lg:grid-cols-[1.05fr_1fr] lg:pb-32 lg:pt-24">
        <div class="rise">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-xs font-bold uppercase tracking-[0.18em] text-amber-200 ring-1 ring-white/15">
                <span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span> Untuk mahasiswa dan pemula
            </span>
            <h1 class="mt-6 text-4xl font-extrabold leading-[1.05] tracking-tight sm:text-6xl">
                Uang saku habis sebelum akhir bulan?
                <span class="text-amber-300">Sekarang kamu tahu ke mana perginya.</span>
            </h1>
            <p class="mt-6 max-w-xl text-lg text-brand-100/85">
                Kantongku membantu kamu mencatat pengeluaran dalam hitungan detik, menjaga batas anggaran, dan menabung untuk tujuan yang kamu mau. Langsung dari browser di HP atau laptop, tanpa unduh aplikasi.
            </p>
            <div class="mt-9 flex flex-wrap items-center gap-4">
                <a href="{{ route('register') }}" class="rounded-2xl bg-amber-400 px-7 py-4 text-base font-extrabold text-brand-950 shadow-xl shadow-amber-500/25 transition hover:-translate-y-0.5 hover:bg-amber-300">Coba gratis sekarang</a>
                <a href="#cara" class="rounded-2xl bg-white/10 px-7 py-4 text-base font-bold text-white ring-1 ring-white/20 transition hover:bg-white/15">Lihat cara kerja</a>
            </div>
            <ul class="mt-8 flex flex-wrap gap-x-6 gap-y-2 text-sm text-brand-100/80">
                @foreach (['Gratis untuk fitur inti', 'Jalan di browser', 'Tanpa kartu kredit'] as $p)
                    <li class="flex items-center gap-2"><span class="grid h-4 w-4 place-items-center rounded-full bg-brand-400 text-[9px] font-extrabold text-brand-950">✓</span>{{ $p }}</li>
                @endforeach
            </ul>
        </div>

        {{-- Mock produk --}}
        <div class="rise-2 relative mx-auto w-full max-w-xl">
            <div class="absolute -inset-4 rounded-[2rem] bg-white/10 blur-2xl"></div>
            <div class="relative rounded-3xl bg-white p-4 text-slate-800 shadow-2xl ring-1 ring-white/30">
                <div class="mb-3 flex items-center gap-1.5 px-1"><span class="h-2.5 w-2.5 rounded-full bg-rose-300"></span><span class="h-2.5 w-2.5 rounded-full bg-amber-300"></span><span class="h-2.5 w-2.5 rounded-full bg-brand-300"></span></div>
                <div class="rounded-2xl bg-gradient-to-br from-brand-900 to-brand-600 p-6 text-white">
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand-200">Total saldo</p>
                    <p class="num mt-2 text-4xl font-extrabold">Rp 668.000</p>
                    <div class="mt-5 grid grid-cols-3 gap-2 text-center text-[11px]">
                        <div class="rounded-xl bg-white/10 p-2.5"><p class="text-brand-100/80">Masuk</p><p class="num text-sm font-bold">Rp 700 rb</p></div>
                        <div class="rounded-xl bg-white/10 p-2.5"><p class="text-brand-100/80">Keluar</p><p class="num text-sm font-bold">Rp 608 rb</p></div>
                        <div class="rounded-xl bg-white/10 p-2.5"><p class="text-brand-100/80">Tabungan</p><p class="num text-sm font-bold">Rp 175 rb</p></div>
                    </div>
                </div>
                <div class="mt-3 grid grid-cols-[1fr_1.1fr] gap-3">
                    <div class="flex items-center gap-4 rounded-2xl bg-slate-50 p-4">
                        <svg viewBox="0 0 120 120" class="h-20 w-20 -rotate-90"><circle cx="60" cy="60" r="50" fill="none" stroke="#e2e8f0" stroke-width="13"/><circle cx="60" cy="60" r="50" fill="none" stroke="#f59e0b" stroke-width="13" stroke-linecap="round" stroke-dasharray="273 314"/></svg>
                        <div><p class="num text-2xl font-extrabold">87%</p><p class="text-[11px] font-semibold text-amber-600">Hati-hati</p></div>
                    </div>
                    <div class="flex items-end justify-between gap-1.5 rounded-2xl bg-slate-50 px-4 pb-3 pt-4">
                        @foreach ([[62, 48], [58, 56], [60, 54], [74, 58], [60, 59], [60, 46]] as [$a, $b])
                            <div class="flex h-20 items-end gap-0.5"><span class="w-2 rounded-t bg-brand-500" style="height: {{ $a }}%"></span><span class="w-2 rounded-t bg-amber-400" style="height: {{ $b }}%"></span></div>
                        @endforeach
                    </div>
                </div>
                <div class="mt-3 space-y-2 rounded-2xl bg-slate-50 p-3 text-xs">
                    @foreach ([['🍜', 'Makan harian', '−Rp 18.000'], ['🛵', 'Ojek ke kampus', '−Rp 12.000'], ['🧺', 'Laundry 3,5 kg', '−Rp 28.000']] as [$ic, $n, $v])
                        <div class="flex items-center gap-3"><span class="grid h-8 w-8 place-items-center rounded-xl bg-white text-base shadow-sm">{{ $ic }}</span><span class="flex-1 font-semibold">{{ $n }}</span><span class="num font-extrabold">{{ $v }}</span></div>
                    @endforeach
                </div>
            </div>
            <div class="absolute -left-6 top-24 hidden rounded-2xl bg-amber-50 px-4 py-3 text-xs font-bold text-amber-800 shadow-xl ring-1 ring-amber-200 sm:block">⚠️ Anggaran sudah 80%</div>
            <div class="absolute -bottom-4 -right-3 hidden rounded-2xl bg-white px-4 py-3 text-xs font-bold text-brand-800 shadow-xl ring-1 ring-brand-100 sm:block">✓ Tercatat otomatis</div>
        </div>
    </div>
</section>

{{-- Angka --}}
<section class="border-b border-slate-200 bg-white">
    <div class="mx-auto grid max-w-7xl grid-cols-2 gap-px bg-slate-200 sm:px-0 lg:grid-cols-4">
        @foreach ([['< 15 dtk', 'target waktu catat satu transaksi'], ['80% dan 100%', 'peringatan batas anggaran'], ['Sekali catat', 'kebutuhan dan laundry jadi pengeluaran'], ['Rp 12.000', 'Premium per bulan, opsional']] as [$a, $b])
            <div class="bg-white px-6 py-8 text-center">
                <p class="num text-2xl font-extrabold text-brand-800 sm:text-3xl">{{ $a }}</p>
                <p class="mt-1 text-xs text-slate-500 sm:text-sm">{{ $b }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Fitur --}}
<section id="fitur" class="bg-slate-50 py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-brand-600">Fitur</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">Semua yang kamu butuh untuk mengatur uang harian</h2>
            <p class="mt-4 text-slate-500">Sederhana di depan, rapi di belakang. Tidak perlu paham akuntansi.</p>
        </div>
        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['⚡', 'Catat dalam hitungan detik', 'Nominal besar, tombol nominal cepat, dan kategori berupa tombol. Satu layar, tanpa ribet.', 'bg-amber-100'],
                ['🎯', 'Anggaran dengan peringatan', 'Tetapkan batas bulanan. Kantongku memberi peringatan di 80% dan 100%, plus batas aman belanja per hari.', 'bg-rose-100'],
                ['📊', 'Ringkasan dan grafik', 'Arus kas 6 bulan dan komposisi pengeluaran per kategori, terbaca sekali lihat.', 'bg-sky-100'],
                ['🧴', 'Kebutuhan vs sisa anggaran', 'Daftar belanja non-jajan dibandingkan dengan sisa anggaran, lengkap dengan rekomendasi menunda.', 'bg-brand-100'],
                ['🧺', 'Laundry otomatis', 'Isi berat dan harga per kg, total dihitung dan langsung masuk sebagai pengeluaran.', 'bg-cyan-100'],
                ['🏁', 'Target tabungan', 'Buat target, setor sedikit demi sedikit, dan pantau progresnya. Premium: tanpa batas dan ada tantangan mingguan.', 'bg-violet-100'],
            ] as [$icon, $title, $desc, $bg])
                <article class="group rounded-3xl bg-white p-7 shadow-card ring-1 ring-slate-100 transition hover:-translate-y-1 hover:shadow-xl">
                    <span class="grid h-14 w-14 place-items-center rounded-2xl text-2xl {{ $bg }}">{{ $icon }}</span>
                    <h3 class="mt-5 text-lg font-extrabold tracking-tight text-slate-900">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $desc }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Cara kerja --}}
<section id="cara" class="bg-white py-20 sm:py-28">
    <div class="mx-auto max-w-7xl px-5 sm:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-brand-600">Cara kerja</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">Mulai dalam tiga langkah</h2>
        </div>
        <div class="mt-14 grid gap-6 lg:grid-cols-3">
            @foreach ([
                ['1', 'Daftar gratis', 'Buat akun dengan email. Kategori seperti makan, transport, dan kuota sudah siap dipakai.'],
                ['2', 'Atur anggaran bulan ini', 'Masukkan batas pengeluaran, misalnya sebesar uang sakumu. Kantongku yang menjaganya.'],
                ['3', 'Catat dan pantau', 'Catat tiap pengeluaran, lalu lihat saldo, grafik, dan peringatan di beranda.'],
            ] as [$n, $t, $d])
                <div class="relative overflow-hidden rounded-3xl bg-brand-50 p-8">
                    <span class="font-serif text-8xl font-black leading-none text-amber-400/90">{{ $n }}</span>
                    <h3 class="mt-4 text-xl font-extrabold text-brand-950">{{ $t }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $d }}</p>
                </div>
            @endforeach
        </div>

        {{-- Sorotan: catat sekali --}}
        <div class="mt-16 overflow-hidden rounded-[2rem] bg-gradient-to-br from-brand-950 to-brand-800 p-8 text-white sm:p-12">
            <div class="grid items-center gap-10 lg:grid-cols-2">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.22em] text-amber-300">Tanpa catat dua kali</p>
                    <h3 class="mt-3 text-3xl font-extrabold leading-tight sm:text-4xl">Sudah beli odol? Satu klik, langsung jadi pengeluaran.</h3>
                    <p class="mt-4 text-brand-100/85">Tandai barang di daftar kebutuhan sebagai dibeli, dan Kantongku otomatis membuat catatan pengeluaran, memperbarui status, serta mengingatkan bila anggaran mulai tipis.</p>
                </div>
                <div class="space-y-3">
                    @foreach ([['Odol', 'Tinggi', 'Rp 18.000', true], ['Sikat gigi', 'Tinggi', 'Rp 15.000', false], ['Kaos polos', 'Sedang', 'Rp 65.000', false]] as [$n, $p, $v, $done])
                        <div class="flex items-center gap-4 rounded-2xl bg-white/10 p-4 ring-1 ring-white/15 backdrop-blur">
                            <span class="grid h-10 w-10 place-items-center rounded-xl {{ $done ? 'bg-brand-400 text-brand-950' : 'bg-white/15' }} font-bold">{{ $done ? '✓' : '🧴' }}</span>
                            <div class="flex-1"><p class="font-bold {{ $done ? 'line-through opacity-60' : '' }}">{{ $n }}</p><p class="text-xs text-brand-200">Prioritas {{ $p }}</p></div>
                            <p class="num text-sm font-extrabold">{{ $v }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Harga --}}
<section id="harga" class="bg-slate-50 py-20 sm:py-28">
    <div class="mx-auto max-w-5xl px-5 sm:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-brand-600">Harga</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">Gratis untuk memulai. Premium kalau kamu mau lebih.</h2>
        </div>
        <div class="mt-14 grid gap-6 lg:grid-cols-2">
            <div class="rounded-3xl bg-white p-8 shadow-card ring-1 ring-slate-100">
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Gratis</p>
                <p class="num mt-3 text-5xl font-extrabold text-slate-900">Rp 0</p>
                <p class="text-sm text-slate-400">selamanya</p>
                <ul class="mt-7 space-y-3 text-sm text-slate-700">
                    @foreach (['Catat pemasukan dan pengeluaran', 'Kategori dan ringkasan mingguan/bulanan', 'Anggaran dengan peringatan 80% dan 100%', 'Daftar kebutuhan dan laundry otomatis', '1 target tabungan'] as $f)
                        <li class="flex gap-3"><span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-slate-100 text-[11px] font-bold text-slate-500">✓</span>{{ $f }}</li>
                    @endforeach
                </ul>
                <a href="{{ route('register') }}" class="mt-8 block rounded-xl bg-slate-900 py-3.5 text-center text-sm font-bold text-white hover:bg-slate-800">Mulai gratis</a>
            </div>
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-brand-950 via-brand-900 to-brand-700 p-8 text-white shadow-glow">
                <div class="absolute -right-12 -top-12 h-44 w-44 rounded-full bg-amber-400/90"></div>
                <div class="relative">
                    <p class="text-xs font-bold uppercase tracking-widest text-amber-300">Premium</p>
                    <p class="num mt-3 text-5xl font-extrabold">Rp 12.000</p>
                    <p class="text-sm text-brand-200">per bulan</p>
                    <ul class="mt-7 space-y-3 text-sm">
                        @foreach (['Semua fitur paket Gratis', 'Target tabungan tanpa batas', 'Pengingat setoran mingguan atau bulanan', 'Tantangan menabung mingguan', 'Ekspor laporan bulanan (CSV)'] as $f)
                            <li class="flex gap-3"><span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-amber-400 text-[11px] font-extrabold text-brand-950">✓</span>{{ $f }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ route('register') }}" class="mt-8 block rounded-xl bg-amber-400 py-3.5 text-center text-sm font-extrabold text-brand-950 hover:bg-amber-300">Daftar, upgrade kapan saja</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FAQ --}}
<section id="faq" class="bg-white py-20 sm:py-28">
    <div class="mx-auto max-w-3xl px-5 sm:px-8">
        <h2 class="text-center text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Pertanyaan yang sering muncul</h2>
        <div class="mt-10 divide-y divide-slate-200 rounded-3xl bg-slate-50 px-6 ring-1 ring-slate-100" x-data="{ open: 0 }">
            @foreach ([
                ['Apakah Kantongku benar-benar gratis?', 'Ya. Fitur inti gratis selamanya, termasuk pencatatan, anggaran, kebutuhan, laundry, dan 1 target tabungan. Premium bersifat opsional.'],
                ['Perlu mengunduh aplikasi?', 'Tidak. Kantongku berjalan di browser, baik di HP maupun laptop, dengan tampilan yang menyesuaikan layar.'],
                ['Bagaimana dengan keamanan data?', 'Kata sandi disimpan terenkripsi (hash), dan setiap pengguna hanya bisa melihat datanya sendiri.'],
                ['Apakah pembayaran Premium sungguhan?', 'Pada versi demo ini pembayaran hanya simulasi, jadi tidak ada uang yang berpindah.'],
            ] as $i => [$q, $a])
                <div class="py-5">
                    <button @click="open = open === {{ $i }} ? null : {{ $i }}" class="flex w-full items-center justify-between gap-4 text-left">
                        <span class="font-bold text-slate-900">{{ $q }}</span>
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-white text-lg font-bold text-brand-700 ring-1 ring-slate-200" x-text="open === {{ $i }} ? '−' : '+'"></span>
                    </button>
                    <p x-show="open === {{ $i }}" x-cloak x-transition class="mt-3 text-sm leading-relaxed text-slate-600">{{ $a }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA akhir --}}
<section class="relative overflow-hidden bg-gradient-to-br from-brand-950 via-brand-900 to-brand-700 py-20 text-center text-white">
    <div class="bg-grid absolute inset-0"></div>
    <div class="absolute -left-20 -top-20 h-64 w-64 rounded-full bg-amber-400/80"></div>
    <div class="relative mx-auto max-w-3xl px-5">
        <h2 class="text-3xl font-extrabold tracking-tight sm:text-5xl">Mulai atur uangmu hari ini.</h2>
        <p class="mt-4 text-brand-100/85">Butuh kurang dari satu menit untuk mendaftar.</p>
        <div class="mt-8 flex flex-wrap justify-center gap-4">
            <a href="{{ route('register') }}" class="rounded-2xl bg-amber-400 px-8 py-4 font-extrabold text-brand-950 shadow-xl hover:bg-amber-300">Daftar gratis</a>
            <a href="{{ route('login') }}" class="rounded-2xl bg-white/10 px-8 py-4 font-bold ring-1 ring-white/25 hover:bg-white/15">Sudah punya akun? Masuk</a>
        </div>
    </div>
</section>

<footer class="bg-brand-950 py-8 text-center text-xs text-brand-200/70">
    <p class="font-semibold text-brand-100">Kantongku</p>
    <p class="mt-1">TI23C · Kelompok 5</p>
</footer>
@endsection
