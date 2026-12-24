# Kantongku (Laravel 11)

Aplikasi web pengelolaan keuangan harian sesuai dokumen perancangan: transaksi, anggaran dengan peringatan,
kebutuhan + laundry otomatis jadi pengeluaran, target tabungan, dan paket Premium (simulasi).

## Cara pasang
1. `composer create-project laravel/laravel kantongku && cd kantongku`
2. Salin isi folder ini ke dalam proyek (timpa file yang sama: `routes/console.php`, `app/Models/User.php`, `app/Http/Controllers/Controller.php`).
3. Di `.env` atur database (atau pakai SQLite bawaan), lalu:
   `APP_LOCALE=id`, `APP_TIMEZONE=Asia/Jakarta`
4. `php artisan migrate --seed`
5. `php artisan serve` lalu buka http://localhost:8000
6. Penjadwal pengingat (opsional): cron `* * * * * php /path/kantongku/artisan schedule:run`

Akun demo (sandi `password`):
- `chila@kantongku.test` (Gratis)
- `nabila@kantongku.test` (Premium)
- `admin@kantongku.test` (Admin, otomatis masuk ke panel admin di `/admin`)

Seeder juga membuat 16 pengguna contoh (`user1@kantongku.test` dst.) beserta pembayarannya agar panel admin terisi.

## Panel admin
Akun dengan kolom `role = admin` bisa membuka `/admin`: ringkasan bisnis (pengguna, Premium aktif, pendapatan, grafik),
kelola pengguna (cari, +1 bulan Premium, cabut Premium, nonaktifkan akun), dan daftar pembayaran + ekspor CSV.
Admin tidak melihat isi transaksi pribadi pengguna. Kolom `role` tidak bisa diisi lewat form (bukan `$fillable`).
Untuk menjadikan akun lain admin: `php artisan tinker` lalu
`User::where('email','x@y.com')->first()->forceFill(['role'=>'admin'])->save();`

## Pembayaran Premium (Midtrans, mendukung DANA)
Tanpa kunci Midtrans, tombol Premium berjalan sebagai **simulasi**. Untuk pembayaran sungguhan:
1. Daftar di https://dashboard.midtrans.com, pilih environment **Sandbox**, buka Settings > Access Keys.
2. Isi `.env`:
   ```
   MIDTRANS_SERVER_KEY=SB-Mid-server-xxxx
   MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxx
   MIDTRANS_IS_PRODUCTION=false
   # opsional, tampilkan hanya DANA (kosong = semua metode aktif):
   MIDTRANS_ENABLED_PAYMENTS=dana
   ```
   lalu `php artisan config:clear`.
3. `php artisan migrate` (menambah tabel `payments` dan kolom peran admin) dan buka menu Premium > Bayar sekarang.
4. Status dikonfirmasi saat pengguna kembali ke aplikasi, jadi bisa dicoba di localhost tanpa webhook.
   Agar aktif otomatis meski pengguna menutup halaman, isi Payment Notification URL di Midtrans
   (Settings > Configuration) dengan `https://domain-kamu/payments/notification` (di localhost pakai ngrok).
5. Untuk uang sungguhan: ajukan aktivasi akun produksi dan metode DANA di Midtrans, lalu ganti kunci
   dan set `MIDTRANS_IS_PRODUCTION=true`. Dana masuk ke rekening yang didaftarkan di Midtrans.

## Catatan
- Tampilan memakai CDN (Tailwind, Alpine.js, Chart.js, Google Fonts) sehingga butuh internet; tidak perlu `npm install`.
- Pengingat saat ini menulis ke log (`storage/logs`); ganti `Log::info` di `SendReminders` dengan Notification untuk email/Web Push.
- Pembayaran Premium hanya simulasi (BR-2).
- Kode ini ditulis dan dilint (`php -l`) tanpa menjalankan Laravel penuh; jalankan `php artisan test` / uji manual alur utama setelah dipasang.
