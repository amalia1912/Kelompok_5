<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function dashboard()
    {
        $start = now()->startOfMonth()->subMonths(5);
        $labels = $signups = $revenue = [];

        $users = User::where('role', 'user')->where('created_at', '>=', $start)->get(['created_at'])->groupBy(fn ($u) => $u->created_at->format('Y-m'));
        $paid = Payment::where('status', 'paid')->where('paid_at', '>=', $start)->get(['amount', 'paid_at'])->groupBy(fn ($p) => $p->paid_at->format('Y-m'));

        for ($i = 0; $i < 6; $i++) {
            $m = $start->copy()->addMonths($i);
            $labels[] = $m->translatedFormat('M');
            $signups[] = count($users->get($m->format('Y-m'), []));
            $revenue[] = (int) $paid->get($m->format('Y-m'), collect())->sum('amount');
        }

        $regular = User::where('role', 'user');
        $totalUsers = (clone $regular)->count();
        $premium = (clone $regular)->where('plan', 'premium')->whereDate('premium_until', '>=', today())->count();

        return view('admin.dashboard', [
            'kpi' => [
                'users' => $totalUsers,
                'premium' => $premium,
                'conversion' => $totalUsers ? (int) round($premium / $totalUsers * 100) : 0,
                'revenue_month' => (int) Payment::where('status', 'paid')->whereBetween('paid_at', [now()->startOfMonth(), now()->endOfMonth()])->sum('amount'),
                'revenue_total' => (int) Payment::where('status', 'paid')->sum('amount'),
                'new_30d' => (clone $regular)->where('created_at', '>=', now()->subDays(30))->count(),
            ],
            'chart' => compact('labels', 'signups', 'revenue'),
            'recent_payments' => Payment::with('user:id,name,email')->latest('id')->limit(6)->get(),
            'recent_users' => (clone $regular)->latest('id')->limit(6)->get(),
        ]);
    }

    public function users(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $plan = $request->query('plan');

        $users = User::where('role', 'user')
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")))
            ->when($plan === 'premium', fn ($query) => $query->where('plan', 'premium')->whereDate('premium_until', '>=', today()))
            ->when($plan === 'free', fn ($query) => $query->where(fn ($w) => $w->where('plan', 'free')->orWhereDate('premium_until', '<', today())))
            ->withCount('transactions') // hanya jumlah, isi transaksi tidak ditampilkan (privasi)
            ->latest('id')->limit(100)->get();

        return view('admin.users', ['users' => $users, 'q' => $q, 'plan' => $plan]);
    }

    public function grantPremium(User $user): RedirectResponse
    {
        abort_if($user->is_admin, 403);
        $user->activatePremium(1);

        return back()->with('success', "Premium {$user->name} ditambah 1 bulan (sampai {$user->fresh()->premium_until->translatedFormat('d M Y')}).");
    }

    public function revokePremium(User $user): RedirectResponse
    {
        abort_if($user->is_admin, 403);
        $user->update(['plan' => 'free', 'premium_until' => null]);

        return back()->with('success', "Premium {$user->name} dicabut.");
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is_admin || $user->id === $request->user()->id, 403);
        $user->forceFill(['is_active' => ! $user->is_active])->save();

        return back()->with('success', $user->is_active ? "Akun {$user->name} diaktifkan kembali." : "Akun {$user->name} dinonaktifkan.");
    }

    public function payments(Request $request)
    {
        $status = in_array($request->query('status'), ['pending', 'paid', 'failed', 'expired'], true) ? $request->query('status') : null;

        $payments = Payment::with('user:id,name,email')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest('id')->limit(200)->get();

        return view('admin.payments', [
            'payments' => $payments,
            'status' => $status,
            'sum_paid' => (int) Payment::where('status', 'paid')->sum('amount'),
            'count' => [
                'paid' => Payment::where('status', 'paid')->count(),
                'pending' => Payment::where('status', 'pending')->count(),
                'failed' => Payment::whereIn('status', ['failed', 'expired'])->count(),
            ],
        ]);
    }

    public function exportPayments(): StreamedResponse
    {
        $rows = Payment::with('user:id,name,email')->orderBy('id')->get();

        return new StreamedResponse(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Order ID', 'Pengguna', 'Email', 'Nominal', 'Metode', 'Status', 'Dibayar', 'Dibuat']);
            foreach ($rows as $p) {
                fputcsv($out, [$p->order_id, $p->user->name, $p->user->email, $p->amount, $p->method_label, $p->status_label, $p->paid_at?->toDateTimeString(), $p->created_at->toDateTimeString()]);
            }
            fclose($out);
        }, 200, ['Content-Type' => 'text/csv; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="pembayaran-kantongku.csv"']);
    }
}
