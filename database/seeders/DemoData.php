<?php

namespace Database\Seeders;

use DateTimeImmutable;

/**
 * Data demo murni PHP (tanpa Eloquent) supaya mudah dibaca dan dites.
 * Dipakai oleh DatabaseSeeder. Skenario mengikuti dua persona di dokumen perancangan.
 */
class DemoData
{
    /** Persona 1: Chila, semester 1, uang saku Rp700.000, paket Gratis. */
    public static function chila(DateTimeImmutable $today): array
    {
        $trx = [];
        $laundry = [];
        $dayNow = (int) $today->format('j');

        for ($m = 5; $m >= 0; $m--) {
            $first = $today->modify('first day of this month')->modify("-{$m} months");
            $dim = (int) $first->format('t');
            $last = $m === 0 ? $dayNow : $dim;
            $date = fn (int $d) => $first->setDate((int) $first->format('Y'), (int) $first->format('n'), $d)->format('Y-m-d');

            if ($m === 5) {
                $trx[] = [$date(1), 'in', 'Uang Saku', 600000, 'Saldo awal', 'manual'];
            }
            $trx[] = [$date(1), 'in', 'Uang Saku', 700000, 'Uang saku bulanan', 'manual'];
            if ($m === 2) {
                $trx[] = [$date(15), 'in', 'Uang Saku', 150000, 'Tambahan dari orang tua', 'manual'];
            }

            for ($d = 1; $d <= $last; $d++) {
                if ($d % 6 !== 0) {
                    $trx[] = [$date($d), 'out', 'Makan', 13000 + (($d * 7 + $m * 3) % 6) * 2500, 'Makan harian', 'manual'];
                }
                if ($d % 4 === 0) {
                    $trx[] = [$date($d), 'out', 'Transport', 12000, 'Ojek ke kampus', 'manual'];
                }
                if ($d === 5) {
                    $trx[] = [$date($d), 'out', 'Kuota', 55000, 'Paket data bulanan', 'manual'];
                }
                if ($d === 12) {
                    $trx[] = [$date($d), 'out', 'Hiburan', 35000, 'Nonton bareng teman', 'manual'];
                }
                if ($d === 7 || $d === 21) {
                    $kg = $d === 7 ? 3.5 : 4.0;
                    $laundry[] = [$date($d), $kg, 8000];
                    $trx[] = [$date($d), 'out', 'Laundry', $kg * 8000, "Laundry {$kg} kg", 'laundry'];
                }
            }

            if ($m === 0) {
                if ($dayNow >= 9) {
                    $trx[] = [$date(9), 'out', 'Kebutuhan', 24000, 'Sabun mandi', 'kebutuhan'];
                }
                if ($dayNow >= 14) {
                    $trx[] = [$date(14), 'out', 'Makan', 65000, 'Traktir ulang tahun teman', 'manual'];
                }
            }
        }

        return [
            'user' => ['name' => 'Chila Anjani', 'email' => 'chila@kantongku.test', 'plan' => 'free'],
            'budget' => 700000,
            'transactions' => $trx,
            'laundry' => $laundry,
            'needs' => [
                ['Odol', 18000, 'tinggi'], ['Sikat gigi', 15000, 'tinggi'], ['Kaos polos', 65000, 'sedang'],
                ['Sabun cuci', 22000, 'sedang'], ['Sandal jepit', 35000, 'rendah'],
            ],
            'bought_needs' => [['Sabun mandi', 24000, 'sedang']],
            'goals' => [['Dana darurat', 500000, 175000, '+3 months', null]],
        ];
    }

    /** Persona 2: Nabila, semester 7, jualan online, paket Premium. */
    public static function nabila(DateTimeImmutable $today): array
    {
        $trx = [];
        $laundry = [];
        $dayNow = (int) $today->format('j');

        for ($m = 5; $m >= 0; $m--) {
            $first = $today->modify('first day of this month')->modify("-{$m} months");
            $dim = (int) $first->format('t');
            $last = $m === 0 ? $dayNow : $dim;
            $date = fn (int $d) => $first->setDate((int) $first->format('Y'), (int) $first->format('n'), $d)->format('Y-m-d');

            $trx[] = [$date(1), 'in', 'Uang Saku', 1000000, 'Kiriman bulanan', 'manual'];
            foreach ([4, 11, 18, 25] as $i => $d) {
                if ($d <= $last) {
                    $trx[] = [$date($d), 'in', 'Usaha', 450000 + (($m + $i) % 4) * 175000, 'Hasil jualan pekan ini', 'manual'];
                }
            }

            for ($d = 1; $d <= $last; $d++) {
                if ($d % 5 !== 0) {
                    $trx[] = [$date($d), 'out', 'Makan', 18000 + (($d * 5 + $m) % 5) * 3000, 'Makan harian', 'manual'];
                }
                if ($d % 3 === 0) {
                    $trx[] = [$date($d), 'out', 'Transport', 15000, 'Antar paket dan kampus', 'manual'];
                }
                if ($d === 3) {
                    $trx[] = [$date($d), 'out', 'Kuota', 90000, 'Kuota dan internet', 'manual'];
                }
                if ($d === 8 || $d === 22) {
                    $trx[] = [$date($d), 'out', 'Lainnya', 520000 + ($m % 3) * 60000, 'Stok barang dagangan', 'manual'];
                }
                if ($d === 15) {
                    $kg = 5.0;
                    $laundry[] = [$date($d), $kg, 7000];
                    $trx[] = [$date($d), 'out', 'Laundry', $kg * 7000, "Laundry {$kg} kg", 'laundry'];
                }
            }
        }

        return [
            'user' => ['name' => 'Nabila Rahma', 'email' => 'nabila@kantongku.test', 'plan' => 'premium'],
            'budget' => 1400000,
            'transactions' => $trx,
            'laundry' => $laundry,
            'needs' => [['Charger laptop', 180000, 'tinggi'], ['Tinta printer', 95000, 'sedang']],
            'bought_needs' => [],
            'goals' => [
                ['Modal laptop baru', 8000000, 3200000, '+6 months', 'bulanan'],
                ['Liburan akhir tahun', 3000000, 650000, '+4 months', 'mingguan'],
            ],
        ];
    }

    /**
     * Pengguna tambahan untuk mengisi panel admin (hanya akun dan pembayaran, tanpa transaksi pribadi).
     * Format: [nama, hari sejak daftar, [[hari lalu bayar, status, metode], ...]]
     */
    public static function crowd(): array
    {
        return [
            ['Rizky Ramadhan', 168, [[160, 'paid', 'dana'], [130, 'paid', 'dana'], [100, 'paid', 'gopay'], [70, 'paid', 'dana'], [40, 'paid', 'dana'], [9, 'paid', 'qris']]],
            ['Putri Aulia', 152, []],
            ['Dimas Prasetyo', 140, [[125, 'paid', 'shopeepay'], [95, 'paid', 'shopeepay']]],
            ['Salsabila Nur', 121, []],
            ['Fajar Hidayat', 109, [[100, 'paid', 'bank_transfer'], [70, 'paid', 'bank_transfer'], [41, 'expired', 'bank_transfer']]],
            ['Aulia Rahmawati', 96, []],
            ['Bagas Saputra', 84, [[76, 'paid', 'dana'], [46, 'paid', 'dana'], [17, 'paid', 'dana']]],
            ['Nadia Safitri', 71, []],
            ['Reza Maulana', 63, [[55, 'paid', 'gopay']]],
            ['Intan Permata', 52, []],
            ['Yoga Pratama', 44, [[36, 'paid', 'qris'], [6, 'paid', 'qris']]],
            ['Citra Dewi', 33, []],
            ['Andika Putra', 27, [[20, 'failed', 'dana']]],
            ['Maya Anggraini', 19, [[14, 'paid', 'dana']]],
            ['Hafiz Alfarizi', 11, []],
            ['Zahra Kamila', 5, [[2, 'pending', 'dana']]],
        ];
    }
}
