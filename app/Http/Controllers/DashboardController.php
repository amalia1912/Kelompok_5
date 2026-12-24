<?php

namespace App\Http\Controllers;

use App\Models\SavingsGoal;
use App\Models\Transaction;
use App\Services\FinanceService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, FinanceService $finance)
    {
        $user = $request->user();
        $period = $request->query('period') === 'week' ? 'week' : 'month';

        $month = $finance->totals($user, now()->startOfMonth(), now()->endOfMonth());

        return view('dashboard', [
            'balance' => $finance->balance($user),
            'month' => $month,
            'budget' => $finance->budgetStatus($user),
            'summary' => $finance->summary($user, $period),
            'trend' => $finance->trend($user, 6),
            'breakdown' => $finance->breakdown($user, now()->startOfMonth(), now()->endOfMonth()),
            'saved_total' => (float) SavingsGoal::where('user_id', $user->id)->sum('saved_amount'),
            'recent' => Transaction::with('category')->where('user_id', $user->id)
                ->orderByDesc('trans_date')->orderByDesc('id')->limit(6)->get(),
            'period' => $period,
        ]);
    }
}
