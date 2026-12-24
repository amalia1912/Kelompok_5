<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\LaundryRecord;
use App\Models\Need;
use App\Models\Transaction;
use App\Services\FinanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NeedController extends Controller
{
    public function index(Request $request, FinanceService $finance)
    {
        $user = $request->user();

        $needs = Need::where('user_id', $user->id)->orderBy('is_bought')
            ->orderByRaw("CASE priority WHEN 'tinggi' THEN 1 WHEN 'sedang' THEN 2 ELSE 3 END")
            ->latest('id')->get();

        $budget = $finance->budgetStatus($user);
        $planned = (float) $needs->where('is_bought', false)->sum('est_price');

        $laundry = LaundryRecord::where('user_id', $user->id)->orderByDesc('laundry_date')->orderByDesc('id')->limit(4)->get();
        $byMonth = LaundryRecord::where('user_id', $user->id)->get()
            ->groupBy(fn ($r) => $r->laundry_date->format('Y-m'))
            ->map(fn ($g) => $g->sum(fn ($r) => $r->total));

        return view('needs.index', [
            'needs' => $needs,
            'planned' => $planned,
            'budget' => $budget,
            'exceeds' => $budget['limit'] > 0 && $planned > max(0, $budget['remaining']),
            'laundry' => $laundry,
            'laundry_month' => (float) ($byMonth[now()->format('Y-m')] ?? 0),
            'laundry_avg' => $byMonth->count() ? (float) $byMonth->avg() : 0.0,
            'today' => now()->toDateString(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'item_name' => ['required', 'string', 'max:80'],
            'est_price' => ['required', 'numeric', 'min:1', 'max:9999999999'],
            'priority' => ['required', 'in:tinggi,sedang,rendah'],
        ]);

        Need::create($data + ['user_id' => $request->user()->id]);

        return back()->with('success', 'Kebutuhan ditambahkan ke daftar.');
    }

    public function destroy(Request $request, Need $need): RedirectResponse
    {
        abort_unless($need->user_id === $request->user()->id, 403);
        $need->delete();

        return back()->with('success', 'Kebutuhan dihapus.');
    }

    /**
     * PATCH /needs/{need}/purchase (KF-10 / BR-4)
     * Satu aksi menghasilkan dua perubahan data secara atomik:
     * INSERT transaksi pengeluaran + UPDATE status kebutuhan (COMMIT atau ROLLBACK).
     */
    public function purchase(Request $request, Need $need, FinanceService $finance): RedirectResponse
    {
        $user = $request->user();
        abort_unless($need->user_id === $user->id, 403);

        if ($need->is_bought) {
            return back()->with('warning', 'Barang ini sudah ditandai dibeli.');
        }

        $data = $request->validate(['actual_price' => ['nullable', 'numeric', 'min:1', 'max:9999999999']]);

        DB::transaction(function () use ($user, $need, $data) {
            $category = Category::firstOrCreate(
                ['user_id' => $user->id, 'name' => 'Kebutuhan', 'type' => 'out'],
                ['icon' => '🧴', 'color' => '#14b88f']
            );

            $trx = Transaction::create([
                'user_id' => $user->id,
                'category_id' => $category->id,
                'type' => 'out',
                'amount' => $data['actual_price'] ?? $need->est_price,
                'trans_date' => now()->toDateString(),
                'note' => $need->item_name,
                'source' => 'kebutuhan',
            ]);

            $need->update(['is_bought' => true, 'transaction_id' => $trx->id]);
        });

        $flash = ['success' => "{$need->item_name} dicatat sebagai pengeluaran."];
        $b = $finance->budgetStatus($user);
        if ($b['level'] === 'over') {
            $flash['warning'] = 'Anggaran bulan ini terlampaui Rp ' . number_format($b['over'], 0, ',', '.') . '.';
        } elseif ($b['level'] === 'warn') {
            $flash['warning'] = "Hati-hati, pemakaian anggaran sudah {$b['percent']}%.";
        }

        return back()->with($flash);
    }
}
