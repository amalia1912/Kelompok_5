<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PremiumController extends Controller
{
    public function show(Request $request, MidtransService $midtrans)
    {
        $user = $request->user();

        return view('premium', [
            'price' => (int) config('midtrans.premium_price'),
            'user' => $user,
            'until_label' => $user->premium_until?->translatedFormat('d F Y'),
            'gateway' => $midtrans->configured(),
            'sandbox' => $midtrans->sandbox(),
            'payments' => $user->payments()->latest('id')->limit(5)->get(),
        ]);
    }

    /** POST /premium/checkout : buat pesanan lalu arahkan ke halaman bayar Midtrans (DANA dll). */
    public function checkout(Request $request, MidtransService $midtrans): RedirectResponse
    {
        if (! $midtrans->configured()) {
            return back()->with('warning', 'Pembayaran belum dikonfigurasi (MIDTRANS_SERVER_KEY kosong).');
        }

        $user = $request->user();

        $payment = Payment::create([
            'user_id' => $user->id,
            'order_id' => 'KTG-' . $user->id . '-' . now()->format('ymdHis') . '-' . Str::upper(Str::random(4)),
            'amount' => (int) config('midtrans.premium_price'),
        ]);

        try {
            $snap = $midtrans->createSnap($payment, $user);
        } catch (\Throwable $e) {
            Log::error('[payment] gagal membuat Snap: ' . $e->getMessage());
            $payment->update(['status' => 'failed']);

            return back()->with('warning', 'Gagal menghubungi layanan pembayaran. Coba lagi sebentar lagi.');
        }

        $payment->update(['redirect_url' => $snap['redirect_url']]);

        return redirect()->away($snap['redirect_url']);
    }

    /** GET /payments/finish : pengguna kembali dari Midtrans. Status dikonfirmasi langsung ke API Midtrans. */
    public function finish(Request $request, MidtransService $midtrans): RedirectResponse
    {
        $payment = Payment::where('user_id', $request->user()->id)
            ->where('order_id', (string) $request->query('order_id'))->first();

        if (! $payment) {
            return redirect()->route('premium');
        }

        if ($payment->status !== 'paid' && ($data = $midtrans->status($payment->order_id))) {
            $payment = $midtrans->apply($payment, $data);
        }

        return redirect()->route('premium')->with(match ($payment->status) {
            'paid' => ['success' => 'Pembayaran berhasil. Premium aktif sampai ' . $request->user()->fresh()->premium_until->translatedFormat('d F Y') . '.'],
            'pending' => ['warning' => 'Pembayaran masih menunggu. Selesaikan di aplikasi pembayaranmu, lalu muat ulang halaman ini.'],
            default => ['warning' => 'Pembayaran tidak berhasil atau dibatalkan. Kamu bisa mencoba lagi.'],
        });
    }

    /** POST /payments/notification : webhook dari Midtrans (tanpa login, diverifikasi dengan signature). */
    public function notification(Request $request, MidtransService $midtrans): JsonResponse
    {
        $data = $request->all();

        if (! $midtrans->validSignature($data)) {
            return response()->json(['message' => 'signature tidak valid'], 403);
        }

        $payment = Payment::where('order_id', $data['order_id'] ?? '')->first();
        if (! $payment) {
            return response()->json(['message' => 'order tidak ditemukan'], 404);
        }

        $midtrans->apply($payment, $data);

        return response()->json(['message' => 'ok']);
    }

    /** Simulasi pembayaran (BR-2). Hanya aktif bila kunci Midtrans belum diisi, agar demo tetap bisa jalan. */
    public function activate(Request $request, MidtransService $midtrans): RedirectResponse
    {
        abort_if($midtrans->configured(), 403, 'Gunakan pembayaran sungguhan.');

        $request->user()->activatePremium(1);

        return redirect()->route('premium')->with('success', 'Premium aktif (mode simulasi, tanpa pembayaran sungguhan).');
    }
}
