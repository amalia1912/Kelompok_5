<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = ['user_id', 'order_id', 'amount', 'status', 'payment_type', 'transaction_id', 'redirect_url', 'paid_at', 'raw'];

    protected function casts(): array
    {
        return ['amount' => 'integer', 'paid_at' => 'datetime', 'raw' => 'array'];
    }

    public function getStatusLabelAttribute(): string
    {
        return ['pending' => 'Menunggu', 'paid' => 'Berhasil', 'failed' => 'Gagal', 'expired' => 'Kedaluwarsa'][$this->status] ?? $this->status;
    }

    public function getMethodLabelAttribute(): string
    {
        return match ($this->payment_type) {
            'dana' => 'DANA', 'gopay' => 'GoPay', 'shopeepay' => 'ShopeePay', 'qris' => 'QRIS',
            'bank_transfer', 'echannel' => 'Virtual Account', 'cstore' => 'Minimarket',
            null, '' => 'Belum dipilih',
            default => strtoupper((string) $this->payment_type),
        };
    }

    public function getDateLabelAttribute(): string
    {
        return $this->created_at->translatedFormat('d M Y, H:i');
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
