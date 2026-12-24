<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Pembayaran Premium lewat Midtrans Snap (DANA, GoPay, ShopeePay, OVO, QRIS, Virtual Account, dll).
 * Tanpa paket tambahan: hanya memakai HTTP client bawaan Laravel.
 */
class MidtransService
{
    public function configured(): bool
    {
        return filled(config('midtrans.server_key'));
    }

    public function sandbox(): bool
    {
        return ! config('midtrans.is_production');
    }

    private function snapUrl(): string
    {
        return $this->sandbox()
            ? 'https://app.sandbox.midtrans.com/snap/v1/transactions'
            : 'https://app.midtrans.com/snap/v1/transactions';
    }

    private function apiUrl(): string
    {
        return $this->sandbox() ? 'https://api.sandbox.midtrans.com/v2' : 'https://api.midtrans.com/v2';
    }

    private function http()
    {
        return Http::withBasicAuth((string) config('midtrans.server_key'), '')->acceptJson()->timeout(20);
    }

    /** Buat transaksi Snap, kembalikan ['token' => ..., 'redirect_url' => ...]. */
    public function createSnap(Payment $payment, User $user): array
    {
        $payload = [
            'transaction_details' => ['order_id' => $payment->order_id, 'gross_amount' => $payment->amount],
            'item_details' => [['id' => 'premium-1m', 'price' => $payment->amount, 'quantity' => 1, 'name' => 'Kantongku Premium 1 bulan']],
            'customer_details' => ['first_name' => $user->name, 'email' => $user->email],
            'callbacks' => ['finish' => route('payments.finish')],
        ];

        if ($methods = config('midtrans.enabled_payments')) {
            $payload['enabled_payments'] = $methods;
        }

        return $this->http()->post($this->snapUrl(), $payload)->throw()->json();
    }

    /** Tanya status transaksi langsung ke Midtrans (tidak bergantung pada webhook). */
    public function status(string $orderId): ?array
    {
        $res = $this->http()->get($this->apiUrl() . '/' . urlencode($orderId) . '/status');

        return $res->successful() ? $res->json() : null;
    }

    /** Verifikasi signature notifikasi: sha512(order_id + status_code + gross_amount + server_key). */
    public function validSignature(array $n): bool
    {
        $expected = hash('sha512', ($n['order_id'] ?? '') . ($n['status_code'] ?? '') . ($n['gross_amount'] ?? '') . config('midtrans.server_key'));

        return hash_equals($expected, (string) ($n['signature_key'] ?? ''));
    }

    /**
     * Terapkan status dari Midtrans ke pembayaran. Idempotent: notifikasi ganda tidak memperpanjang Premium dua kali.
     */
    public function apply(Payment $payment, array $d): Payment
    {
        $status = $d['transaction_status'] ?? '';
        $fraud = $d['fraud_status'] ?? 'accept';

        $new = match (true) {
            $status === 'settlement', $status === 'capture' && $fraud === 'accept' => 'paid',
            in_array($status, ['deny', 'cancel', 'failure'], true) => 'failed',
            $status === 'expire' => 'expired',
            default => 'pending',
        };

        // Nominal harus sama dengan pesanan (cegah manipulasi).
        if (isset($d['gross_amount']) && (int) round((float) $d['gross_amount']) !== $payment->amount) {
            Log::warning("[payment] nominal tidak cocok untuk {$payment->order_id}");

            return $payment;
        }

        DB::transaction(function () use ($payment, $d, $new) {
            $p = Payment::lockForUpdate()->find($payment->id);
            if ($p->status === 'paid') {
                return; // sudah diproses
            }

            $p->fill([
                'status' => $new,
                'payment_type' => $d['payment_type'] ?? $p->payment_type,
                'transaction_id' => $d['transaction_id'] ?? $p->transaction_id,
                'raw' => $d,
            ]);

            if ($new === 'paid') {
                $p->paid_at = now();
                $p->user->activatePremium(1);
            }

            $p->save();
        });

        return $payment->refresh();
    }
}
