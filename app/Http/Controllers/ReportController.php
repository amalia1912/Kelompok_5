<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /** GET /reports/monthly?month=YYYY-MM : ekspor laporan bulanan (KF-14, Premium). */
    public function monthly(Request $request)
    {
        $user = $request->user();

        if (! $user->is_premium) {
            return redirect()->route('premium')->with('warning', 'Ekspor laporan adalah fitur Premium.');
        }

        $month = Carbon::createFromFormat('Y-m', $request->query('month', now()->format('Y-m')))->startOfMonth();
        $rows = Transaction::with('category')->where('user_id', $user->id)
            ->whereBetween('trans_date', [$month->toDateString(), $month->copy()->endOfMonth()->toDateString()])
            ->orderBy('trans_date')->get();

        $filename = 'laporan-kantongku-' . $month->format('Y-m') . '.csv';

        return new StreamedResponse(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar terbaca benar di Excel
            fputcsv($out, ['Tanggal', 'Jenis', 'Kategori', 'Nominal', 'Catatan', 'Sumber']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->trans_date->toDateString(),
                    $r->type === 'in' ? 'Pemasukan' : 'Pengeluaran',
                    $r->category->name,
                    $r->amount,
                    $r->note,
                    $r->source,
                ]);
            }
            fclose($out);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
