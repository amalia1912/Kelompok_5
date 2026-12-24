<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Need extends Model
{
    protected $fillable = ['user_id', 'transaction_id', 'item_name', 'est_price', 'priority', 'is_bought'];

    protected function casts(): array
    {
        return ['est_price' => 'float', 'is_bought' => 'boolean'];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function transaction(): BelongsTo { return $this->belongsTo(Transaction::class); }
}
