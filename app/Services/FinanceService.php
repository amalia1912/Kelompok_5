<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Carbon;

/**
 * Seluruh perhitungan keuangan ada di sini (lapisan "Logika" pada arsitektur).
 * Semua query difilter user_id (BR-5).
 */
class FinanceService
{
    /** @return array{in: float, out: float} */
    public function totals(User $user, Carbon $from, Carbon $to): array
    {
        $rows = Transaction::where('user_id', $user->id)
            ->whereBetween('trans_date', [$from->toDateString(), $to->toDateString()])
            ->selectRaw('type, SUM(amount) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return ['in' => (float) ($rows['in'] ?? 0), 'out' => (float) ($rows['out'] ?? 0)];
    }

    public function balance(User $user): float
    {
        $rows = Transaction::where('user_id', $user->id)
            ->selectRaw('type, SUM(amount) as total')->groupBy('type')->pluck('total', 'type');

        return (float) ($rows['in'] ?? 0) - (float) ($rows['out'] ?? 0);
    }

    public function monthlyBudget(User $user, ?Carbon $month = null): ?Budget
    {
        $month ??= now();

        return Budget::where('user_id', $user->id)
            ->where('period', $month->format('Y-m'))
            ->whereNull('category_id')
            ->first();
    }

    /**
     * Status anggaran bulan berjalan (KF-05): ok < 80%, warn >= 80%, over >= 100%.
     */
    public function budgetStatus(User $user): array
    {
        $budget = $this->monthlyBudget($user);
        $limit = $budget ? (float) $budget->limit_amount : 0.0;
        $used = $this->totals($user, now()->startOfMonth(), now()->endOfMonth())['out'];
        $percent = $limit > 0 ? (int) round($used / $limit * 100) : 0;

        $level = match (true) {
            $limit <= 0 => 'none',
            $percent >= 100 => 'over',
            $percent >= 80 => 'warn',
            default => 'ok',
        };

        $daysLeft = max(1, now()->daysInMonth - now()->day + 1); // termasuk hari ini
        $remaining = $limit - $used;

        return [
            'limit' => $limit,
            'used' => $used,
            'remaining' => $remaining,
            'over' => max(0, $used - $limit),
            'percent' => $percent,
            'level' => $level,
            'days_left' => $daysLeft,
            'safe_daily' => $limit > 0 ? max(0, $remaining) / $daysLeft : 0,
        ];
    }

    /** Arus kas N bulan terakhir untuk grafik batang. */
    public function trend(User $user, int $months = 6): array
    {
        $start = now()->startOfMonth()->subMonths($months - 1);

        $byMonth = Transaction::where('user_id', $user->id)
            ->where('trans_date', '>=', $start->toDateString())
            ->get(['type', 'amount', 'trans_date'])
            ->groupBy(fn ($t) => $t->trans_date->format('Y-m'));

        $labels = $income = $expense = [];
        for ($i = 0; $i < $months; $i++) {
            $m = $start->copy()->addMonths($i);
            $rows = $byMonth->get($m->format('Y-m'), collect());
            $labels[] = $m->translatedFormat('M');
            $income[] = (float) $rows->where('type', 'in')->sum('amount');
            $expense[] = (float) $rows->where('type', 'out')->sum('amount');
        }

        return compact('labels', 'income', 'expense');
    }

    /** Komposisi pengeluaran per kategori untuk grafik donat. */
    public function breakdown(User $user, Carbon $from, Carbon $to): array
    {
        $rows = Transaction::with('category')
            ->where('user_id', $user->id)->where('type', 'out')
            ->whereBetween('trans_date', [$from->toDateString(), $to->toDateString()])
            ->get()
            ->groupBy('category_id')
            ->map(fn ($g) => [
                'name' => $g->first()->category->name,
                'icon' => $g->first()->category->icon,
                'color' => $g->first()->category->color,
                'total' => (float) $g->sum('amount'),
            ])
            ->sortByDesc('total')
            ->values();

        $sum = (float) $rows->sum('total');

        return [
            'rows' => $rows->map(fn ($r) => $r + ['share' => $sum > 0 ? round($r['total'] / $sum * 100) : 0])->all(),
            'labels' => $rows->pluck('name')->all(),
            'values' => $rows->pluck('total')->all(),
            'colors' => $rows->pluck('color')->all(),
            'sum' => $sum,
        ];
    }

    /** Ringkasan mingguan atau bulanan (KF-04). */
    public function summary(User $user, string $period = 'month'): array
    {
        [$from, $to, $label] = $period === 'week'
            ? [now()->startOfWeek(), now()->endOfWeek(), 'Minggu ini']
            : [now()->startOfMonth(), now()->endOfMonth(), now()->translatedFormat('F Y')];

        $t = $this->totals($user, $from, $to);
        $days = $period === 'week' ? now()->dayOfWeekIso : now()->day; // hari berjalan pada periode

        return [
            'period' => $period,
            'label' => $label,
            'in' => $t['in'],
            'out' => $t['out'],
            'net' => $t['in'] - $t['out'],
            'avg_daily' => $t['out'] / $days,
        ];
    }
}
