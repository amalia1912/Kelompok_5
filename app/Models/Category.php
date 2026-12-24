<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['user_id', 'name', 'type', 'icon', 'color'];

    /** Kategori bawaan yang dibuat saat pengguna mendaftar (KF-03). */
    public const DEFAULTS = [
        ['Makan',       'out', '🍜', '#f59e0b'],
        ['Transport',   'out', '🛵', '#3b82f6'],
        ['Kuota',       'out', '📶', '#8b5cf6'],
        ['Kebutuhan',   'out', '🧴', '#14b88f'],
        ['Laundry',     'out', '🧺', '#06b6d4'],
        ['Hiburan',     'out', '🎬', '#ec4899'],
        ['Lainnya',     'out', '📦', '#94a3b8'],
        ['Uang Saku',   'in',  '💼', '#10b981'],
        ['Usaha',       'in',  '🛍️', '#0ea5e9'],
        ['Lainnya',     'in',  '✨', '#a3a3a3'],
    ];

    public static function seedDefaultsFor(User $user): void
    {
        foreach (self::DEFAULTS as [$name, $type, $icon, $color]) {
            self::firstOrCreate(
                ['user_id' => $user->id, 'name' => $name, 'type' => $type],
                ['icon' => $icon, 'color' => $color]
            );
        }
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function transactions(): HasMany { return $this->hasMany(Transaction::class); }
}
