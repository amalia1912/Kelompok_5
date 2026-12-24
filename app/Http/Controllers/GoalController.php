<?php

namespace App\Http\Controllers;

use App\Models\SavingsChallenge;
use App\Models\SavingsGoal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GoalController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $goals = SavingsGoal::with('challenges')->where('user_id', $user->id)->latest('id')->get();

        return view('goals.index', [
            'goals' => $goals,
            'can_add' => $user->is_premium || $goals->count() < 1,
            'upgrade' => session('upgrade', false),
        ]);
    }

    /**
     * POST /goals (KF-06, KF-11, BR-1)
     * Pengecekan paket dilakukan di SERVER, bukan hanya di layar:
     * pengguna Gratis yang sudah punya 1 target mendapat 403.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->is_premium && $user->goals()->count() >= 1) {
            if ($request->expectsJson()) {
                abort(403, 'Paket Gratis dibatasi 1 target tabungan.');
            }

            return redirect()->route('goals.index')
                ->with('upgrade', true)
                ->with('warning', 'Paket Gratis dibatasi 1 target tabungan.');
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:80'],
            'target_amount' => ['required', 'numeric', 'min:1', 'max:9999999999'],
            'deadline' => ['nullable', 'date', 'after:today'],
            'deposit_schedule' => ['nullable', 'in:mingguan,bulanan'],
        ]);

        if (! $user->is_premium) {
            $data['deposit_schedule'] = null; // pengingat setoran = fitur Premium
        }

        SavingsGoal::create($data + ['user_id' => $user->id]);

        return redirect()->route('goals.index')->with('success', 'Target tabungan dibuat. Semangat menabung!');
    }

    public function deposit(Request $request, SavingsGoal $goal): RedirectResponse
    {
        abort_unless($goal->user_id === $request->user()->id, 403);

        $data = $request->validate(['amount' => ['required', 'numeric', 'min:1', 'max:9999999999']]);
        $goal->increment('saved_amount', $data['amount']);

        return back()->with('success', 'Setoran tabungan tercatat.');
    }

    public function destroy(Request $request, SavingsGoal $goal): RedirectResponse
    {
        abort_unless($goal->user_id === $request->user()->id, 403);
        $goal->delete();

        return back()->with('success', 'Target dihapus.');
    }

    /** KF-13 (Premium): tantangan menabung mingguan, naik bertahap tiap minggu. */
    public function challenge(Request $request, SavingsGoal $goal): RedirectResponse
    {
        $user = $request->user();
        abort_unless($goal->user_id === $user->id, 403);

        if (! $user->is_premium) {
            return redirect()->route('premium')->with('warning', 'Tantangan mingguan adalah fitur Premium.');
        }

        if ($goal->challenges()->exists()) {
            return back()->with('warning', 'Tantangan untuk target ini sudah dibuat.');
        }

        $base = max(5000, (int) round($goal->remaining / 40 / 1000) * 1000);
        foreach (range(1, 4) as $week) {
            SavingsChallenge::create([
                'user_id' => $user->id, 'goal_id' => $goal->id,
                'week' => $week, 'amount' => $base * $week,
            ]);
        }

        return back()->with('success', 'Tantangan 4 minggu dibuat.');
    }

    public function toggleChallenge(Request $request, SavingsChallenge $challenge): RedirectResponse
    {
        abort_unless($challenge->user_id === $request->user()->id, 403);

        $done = ! $challenge->is_done;
        $challenge->update(['is_done' => $done]);
        $challenge->goal()->increment('saved_amount', $done ? $challenge->amount : -$challenge->amount);

        return back()->with('success', $done ? 'Tantangan selesai, setoran dicatat.' : 'Tantangan dibatalkan.');
    }
}
