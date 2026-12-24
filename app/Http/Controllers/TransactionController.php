<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\FinanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    public function index(Request $request, FinanceService $finance)
    {
        $user = $request->user();
        $month = Carbon::createFromFormat('Y-m', $request->query('month', now()->format('Y-m')))->startOfMonth();
        $type = in_array($request->query('type'), ['in', 'out'], true) ? $request->query('type') : null;

        $transactions = Transaction::with('category')
            ->where('user_id', $user->id)
            ->whereBetween('trans_date', [$month->toDateString(), $month->copy()->endOfMonth()->toDateString()])
            ->when($type, fn ($q) => $q->where('type', $type))
            ->orderByDesc('trans_date')->orderByDesc('id')
            ->limit(200)->get();

        return view('transactions.index', [
            'transactions' => $transactions,
            'categories' => $user->categories()->orderBy('name')->get(['id', 'name', 'type', 'icon', 'color']),
            'totals' => $finance->totals($user, $month, $month->copy()->endOfMonth()),
            'month' => $month->format('Y-m'),
            'month_label' => $month->translatedFormat('F Y'),
            'prev_month' => $month->copy()->subMonth()->format('Y-m'),
            'next_month' => $month->copy()->addMonth()->format('Y-m'),
            'type' => $type,
            'today' => now()->toDateString(),
        ]);
    }

    public function store(Request $request, FinanceService $finance): RedirectResponse
    {
        $data = $this->validated($request);
        $data['user_id'] = $request->user()->id;
        $data['source'] = 'manual';
        Transaction::create($data);

        return back()->with($this->flash($request, $finance, $data['type']));
    }

    public function update(Request $request, Transaction $transaction, FinanceService $finance): RedirectResponse
    {
        $this->authorizeOwner($request, $transaction);
        $transaction->update($this->validated($request));

        return back()->with($this->flash($request, $finance, $transaction->type, 'Transaksi diperbarui.'));
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorizeOwner($request, $transaction);
        $transaction->delete();

        return back()->with('success', 'Transaksi dihapus.');
    }

    private function validated(Request $request): array
    {
        $userId = $request->user()->id;

        return $request->validate([
            'type' => ['required', Rule::in(['in', 'out'])],
            'amount' => ['required', 'numeric', 'min:1', 'max:9999999999'],
            'category_id' => ['required', Rule::exists('categories', 'id')->where('user_id', $userId)],
            'trans_date' => ['required', 'date', 'before_or_equal:today'],
            'note' => ['nullable', 'string', 'max:160'],
        ]);
    }

    private function authorizeOwner(Request $request, Transaction $transaction): void
    {
        abort_unless($transaction->user_id === $request->user()->id, 403);
    }

    /** Pesan sukses, ditambah peringatan anggaran 80% / 100% (KF-05). */
    private function flash(Request $request, FinanceService $finance, string $type, string $success = 'Transaksi tersimpan.'): array
    {
        $flash = ['success' => $success];

        if ($type === 'out') {
            $b = $finance->budgetStatus($request->user());
            if ($b['level'] === 'over') {
                $flash['warning'] = 'Anggaran bulan ini terlampaui Rp ' . number_format($b['over'], 0, ',', '.') . '.';
            } elseif ($b['level'] === 'warn') {
                $flash['warning'] = "Hati-hati, pemakaian anggaran sudah {$b['percent']}%.";
            }
        }

        return $flash;
    }
}
