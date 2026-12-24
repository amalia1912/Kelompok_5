<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\LaundryRecord;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaundryController extends Controller
{
    /** KF-09 + KF-10: catat laundry dan otomatis jadi pengeluaran. */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'weight_kg' => ['required', 'numeric', 'min:0.1', 'max:100'],
            'price_per_kg' => ['required', 'numeric', 'min:1', 'max:1000000'],
            'laundry_date' => ['required', 'date', 'before_or_equal:today'],
        ]);

        DB::transaction(function () use ($user, $data) {
            $category = Category::firstOrCreate(
                ['user_id' => $user->id, 'name' => 'Laundry', 'type' => 'out'],
                ['icon' => '🧺', 'color' => '#06b6d4']
            );

            $total = round($data['weight_kg'] * $data['price_per_kg'], 2);

            $trx = Transaction::create([
                'user_id' => $user->id,
                'category_id' => $category->id,
                'type' => 'out',
                'amount' => $total,
                'trans_date' => $data['laundry_date'],
                'note' => "Laundry {$data['weight_kg']} kg",
                'source' => 'laundry',
            ]);

            LaundryRecord::create($data + ['user_id' => $user->id, 'transaction_id' => $trx->id]);
        });

        return back()->with('success', 'Laundry dicatat dan masuk ke pengeluaran.');
    }

    public function destroy(Request $request, LaundryRecord $laundry): RedirectResponse
    {
        abort_unless($laundry->user_id === $request->user()->id, 403);

        DB::transaction(function () use ($laundry) {
            $laundry->transaction?->delete();
            $laundry->delete();
        });

        return back()->with('success', 'Catatan laundry dihapus.');
    }
}
