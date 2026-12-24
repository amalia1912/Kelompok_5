<?php

namespace App\Support;

class Money
{
    /** Format angka ke Rupiah: 1500000 => "Rp 1.500.000" */
    public static function rp(float|int|string|null $n): string
    {
        return 'Rp ' . number_format((float) $n, 0, ',', '.');
    }

    /** Format ringkas untuk kartu KPI: 1500000 => "Rp 1,5 jt" */
    public static function short(float|int|string|null $n): string
    {
        $n = (float) $n;
        $abs = abs($n);
        $sign = $n < 0 ? '-' : '';

        if ($abs >= 1_000_000_000) {
            return $sign . 'Rp ' . rtrim(rtrim(number_format($abs / 1_000_000_000, 1, ',', '.'), '0'), ',') . ' M';
        }
        if ($abs >= 1_000_000) {
            return $sign . 'Rp ' . rtrim(rtrim(number_format($abs / 1_000_000, 1, ',', '.'), '0'), ',') . ' jt';
        }
        if ($abs >= 1_000) {
            return $sign . 'Rp ' . rtrim(rtrim(number_format($abs / 1_000, 1, ',', '.'), '0'), ',') . ' rb';
        }

        return $sign . 'Rp ' . number_format($abs, 0, ',', '.');
    }
}
