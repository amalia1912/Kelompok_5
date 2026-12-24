<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SavingsGoal extends Model
{
    protected $fillable = ['user_id', 'title', 'target_amount', 'saved_amount', 'deadline', 'deposit_schedule'];

    protected function casts(): array
    {
        return ['target_amount' => 'float', 'saved_amount' => 'float', 'deadline' => 'date'];
    }

    public function getPercentAttribute(): int
    {
        return $this->target_amount > 0
            ? (int) min(100, round($this->saved_amount / $this->target_amount * 100))
            : 0;
    }

    public function getRemainingAttribute(): float
    {
        return max(0, $this->target_amount - $this->saved_amount);
    }

    public function getDeadlineLabelAttribute(): string
    {
        return $this->deadline ? $this->deadline->translatedFormat('d M Y') : 'Tanpa tenggat';
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function challenges(): HasMany { return $this->hasMany(SavingsChallenge::class, 'goal_id'); }
}
