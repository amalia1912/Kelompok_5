<?php

namespace App\Console\Commands;

use App\Models\SavingsGoal;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Aktor "Scheduler" pada use case diagram (UC-08).
 * Dijadwalkan di routes/console.php. Saat ini menulis ke log;
 * ganti Log::info dengan Notification (Web Push / email) saat siap rilis.
 */
class SendReminders extends Command
{
    protected $signature = 'kantongku:reminders {--type=daily : daily atau deposit}';

    protected $description = 'Kirim pengingat catat harian (semua pengguna) dan pengingat setoran (Premium).';

    public function handle(): int
    {
        return $this->option('type') === 'deposit' ? $this->deposits() : $this->daily();
    }

    private function daily(): int
    {
        $count = 0;
        User::query()->each(function (User $user) use (&$count) {
            $has = Transaction::where('user_id', $user->id)->whereDate('trans_date', today())->exists();
            if (! $has) {
                Log::info("[reminder:daily] {$user->email} belum mencatat hari ini.");
                $count++;
            }
        });

        $this->info("Pengingat harian dikirim ke {$count} pengguna.");

        return self::SUCCESS;
    }

    private function deposits(): int
    {
        $count = 0;
        SavingsGoal::with('user')->whereNotNull('deposit_schedule')->each(function (SavingsGoal $goal) use (&$count) {
            if ($goal->user->is_premium && $goal->saved_amount < $goal->target_amount) {
                Log::info("[reminder:deposit] {$goal->user->email} jadwal {$goal->deposit_schedule}: {$goal->title}");
                $count++;
            }
        });

        $this->info("Pengingat setoran dikirim: {$count}.");

        return self::SUCCESS;
    }
}
