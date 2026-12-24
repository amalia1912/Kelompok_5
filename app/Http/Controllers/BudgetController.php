<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    /** PUT /budget : atur anggaran total bulan berjalan. */
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate(['limit_amount' => ['required', 'numeric', 'min:1', 'max:9999999999']]);

        Budget::updateOrCreate(
            ['user_id' => $request->user()->id, 'category_id' => null, 'period' => now()->format('Y-m')],
            ['limit_amount' => $data['limit_amount']]
        );

        return back()->with('success', 'Anggaran bulan ini diperbarui.');
    }
}
