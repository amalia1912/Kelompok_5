<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaundryRecord extends Model
{
    protected $fillable = ['user_id', 'transaction_id', 'weight_kg', 'price_per_kg', 'laundry_date'];

    protected function casts(): array
    {
        return ['weight_kg' => 'float', 'price_per_kg' => 'float', 'laundry_date' => 'date'];
    }

    public function getTotalAttribute(): float
    {
        return round($this->weight_kg * $this->price_per_kg, 2);
    }

    public function getDateLabelAttribute(): string
    {
        return $this->laundry_date->translatedFormat('d M Y');
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function transaction(): BelongsTo { return $this->belongsTo(Transaction::class); }
}
