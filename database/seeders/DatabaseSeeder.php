<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Category;
use App\Models\LaundryRecord;
use App\Models\Need;
use App\Models\Payment;
use App\Models\SavingsChallenge;
use App\Models\SavingsGoal;
use App\Models\Transaction;
use App\Models\User;
use DateTimeImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $today = new DateTimeImmutable('today');

        foreach ([DemoData::chila($today), DemoData::nabila($today)] as $demo) {
            DB::transaction(fn () => $this->seedUser($demo, $today));
        }

        $this->seedAdminAndCrowd($today);

        $this->command?->info('Akun demo: chila@kantongku.test (Gratis), nabila@kantongku.test (Premium), admin@kantongku.test (Admin). Sandi: password');
    }

    private function seedUser(array $demo, DateTimeImmutable $today): void
    {
        $user = User::updateOrCreate(
            ['email' => $demo['user']['email']],
            [
                'name' => $demo['user']['name'],
                'password' => 'password',
                'plan' => $demo['user']['plan'],
                'premium_until' => $demo['user']['plan'] === 'premium' ? $today->modify('+20 days')->format('Y-m-d') : null,
            ]
        );

        Category::seedDefaultsFor($user);

        if ($user->plan === 'premium') {
            Payment::updateOrCreate(['order_id' => 'KTG-DEMO-' . $user->id], [
                'user_id' => $user->id, 'amount' => 12000, 'status' => 'paid', 'payment_type' => 'dana',
                'paid_at' => $today->modify('-10 days'),
            ]);
        }
        $cat = fn (string $name, string $type) => Category::where(['user_id' => $user->id, 'name' => $name, 'type' => $type])->value('id');

        // Bersihkan data lama agar seeder aman dijalankan ulang.
        Transaction::where('user_id', $user->id)->delete();
        LaundryRecord::where('user_id', $user->id)->delete();
        Need::where('user_id', $user->id)->delete();
        SavingsGoal::where('user_id', $user->id)->delete();
        Budget::where('user_id', $user->id)->delete();

        foreach ($demo['transactions'] as [$date, $type, $category, $amount, $note, $source]) {
            Transaction::create([
                'user_id' => $user->id, 'category_id' => $cat($category, $type), 'type' => $type,
                'amount' => $amount, 'trans_date' => $date, 'note' => $note, 'source' => $source,
            ]);
        }

        foreach ($demo['laundry'] as [$date, $kg, $price]) {
            $trx = Transaction::where(['user_id' => $user->id, 'source' => 'laundry', 'trans_date' => $date])->first();
            LaundryRecord::create([
                'user_id' => $user->id, 'transaction_id' => $trx?->id,
                'weight_kg' => $kg, 'price_per_kg' => $price, 'laundry_date' => $date,
            ]);
        }

        Budget::create([
            'user_id' => $user->id, 'category_id' => null,
            'limit_amount' => $demo['budget'], 'period' => $today->format('Y-m'),
        ]);

        foreach ($demo['needs'] as [$name, $price, $priority]) {
            Need::create(['user_id' => $user->id, 'item_name' => $name, 'est_price' => $price, 'priority' => $priority]);
        }
        foreach ($demo['bought_needs'] as [$name, $price, $priority]) {
            $trx = Transaction::where(['user_id' => $user->id, 'source' => 'kebutuhan', 'note' => $name])->first();
            Need::create([
                'user_id' => $user->id, 'item_name' => $name, 'est_price' => $price,
                'priority' => $priority, 'is_bought' => true, 'transaction_id' => $trx?->id,
            ]);
        }

        foreach ($demo['goals'] as $i => [$title, $target, $saved, $deadline, $schedule]) {
            $goal = SavingsGoal::create([
                'user_id' => $user->id, 'title' => $title, 'target_amount' => $target, 'saved_amount' => $saved,
                'deadline' => $today->modify($deadline)->format('Y-m-d'), 'deposit_schedule' => $schedule,
            ]);

            if ($user->plan === 'premium' && $i === 1) {
                foreach ([1 => 25000, 2 => 50000, 3 => 75000, 4 => 100000] as $week => $amount) {
                    SavingsChallenge::create([
                        'user_id' => $user->id, 'goal_id' => $goal->id,
                        'week' => $week, 'amount' => $amount, 'is_done' => $week <= 2,
                    ]);
                }
            }
        }
    }

    private function seedAdminAndCrowd(DateTimeImmutable $today): void
    {
        // role dan is_active tidak boleh diisi lewat mass assignment, jadi memakai forceFill.
        $admin = User::firstOrNew(['email' => 'admin@kantongku.test']);
        $admin->forceFill(['name' => 'Admin Kantongku', 'password' => 'password', 'plan' => 'free', 'role' => 'admin', 'is_active' => true])->save();

        // Ratakan tanggal daftar dua akun demo utama agar grafik pendaftar masuk akal.
        User::where('email', 'chila@kantongku.test')->first()?->forceFill(['created_at' => $today->modify('-50 days')])->save();
        User::where('email', 'nabila@kantongku.test')->first()?->forceFill(['created_at' => $today->modify('-170 days')])->save();

        foreach (DemoData::crowd() as $i => [$name, $joined, $payments]) {
            $email = 'user' . ($i + 1) . '@kantongku.test';
            $user = User::firstOrNew(['email' => $email]);
            $user->forceFill(['name' => $name, 'password' => 'password', 'role' => 'user', 'is_active' => true, 'created_at' => $today->modify("-{$joined} days")])->save();
            Category::seedDefaultsFor($user);
            Payment::where('user_id', $user->id)->delete();

            $lastPaid = null;
            foreach ($payments as $k => [$daysAgo, $status, $method]) {
                $when = $today->modify("-{$daysAgo} days")->setTime(9 + $k, 15);
                (new Payment)->forceFill([
                    'user_id' => $user->id, 'order_id' => sprintf('KTG-%d-%s-%d', $user->id, $when->format('ymd'), $k),
                    'amount' => 12000, 'status' => $status, 'payment_type' => $method,
                    'paid_at' => $status === 'paid' ? $when : null, 'created_at' => $when, 'updated_at' => $when,
                ])->save();
                if ($status === 'paid') {
                    $lastPaid = $when;
                }
            }

            $user->forceFill($lastPaid
                ? ['plan' => 'premium', 'premium_until' => $lastPaid->modify('+1 month')->format('Y-m-d')]
                : ['plan' => 'free', 'premium_until' => null])->save();
        }
    }
}
