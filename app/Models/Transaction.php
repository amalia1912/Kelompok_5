<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = ['user_id', 'category_id', 'type', 'amount', 'trans_date', 'note', 'source'];

    protected function casts(): array
    {
        return ['amount' => 'float', 'trans_date' => 'date'];
    }

    public function getDateLabelAttribute(): string
    {
        return $this->trans_date->translatedFormat('d M Y');
    }

    public function getDateIsoAttribute(): string
    {
        return $this->trans_date->toDateString();
    }

    public function getSourceLabelAttribute(): string
    {
        return match ($this->source) {
            'kebutuhan' => 'Dari kebutuhan',
            'laundry' => 'Dari laundry',
            default => 'Manual',
        };
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
}
