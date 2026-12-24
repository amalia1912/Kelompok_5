<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'plan', 'premium_until'];

    // role dan is_active sengaja TIDAK masuk $fillable: hanya diubah lewat kode admin, bukan input form.

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'premium_until' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /** Premium aktif = plan premium dan belum melewati premium_until (BR-3). */
    public function getIsPremiumAttribute(): bool
    {
        return $this->plan === 'premium'
            && $this->premium_until !== null
            && $this->premium_until->endOfDay()->isFuture();
    }

    public function getIsAdminAttribute(): bool
    {
        return $this->role === 'admin';
    }

    public function getJoinedLabelAttribute(): string
    {
        return $this->created_at->translatedFormat('d M Y');
    }

    public function getPremiumUntilLabelAttribute(): ?string
    {
        return $this->premium_until?->translatedFormat('d M Y');
    }

    public function getInitialsAttribute(): string
    {
        return collect(explode(' ', trim($this->name)))
            ->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
    }

    /** Aktifkan atau perpanjang Premium. Jika masih aktif, masa berlaku ditambah dari tanggal berakhir. */
    public function activatePremium(int $months = 1): void
    {
        $from = $this->is_premium ? $this->premium_until->copy() : now();

        $this->update([
            'plan' => 'premium',
            'premium_until' => $from->addMonths($months)->toDateString(),
        ]);
    }

    public function categories(): HasMany { return $this->hasMany(Category::class); }
    public function transactions(): HasMany { return $this->hasMany(Transaction::class); }
    public function budgets(): HasMany { return $this->hasMany(Budget::class); }
    public function goals(): HasMany { return $this->hasMany(SavingsGoal::class); }
    public function needs(): HasMany { return $this->hasMany(Need::class); }
    public function laundryRecords(): HasMany { return $this->hasMany(LaundryRecord::class); }
    public function payments(): HasMany { return $this->hasMany(Payment::class); }
}
