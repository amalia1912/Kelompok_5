<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavingsChallenge extends Model
{
    protected $fillable = ['user_id', 'goal_id', 'week', 'amount', 'is_done'];

    protected function casts(): array
    {
        return ['amount' => 'float', 'is_done' => 'boolean'];
    }

    public function goal(): BelongsTo { return $this->belongsTo(SavingsGoal::class, 'goal_id'); }
}
