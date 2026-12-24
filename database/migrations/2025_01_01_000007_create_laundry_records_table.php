<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laundry_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('transaction_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('weight_kg', 6, 2);
            $table->decimal('price_per_kg', 12, 2);
            $table->date('laundry_date');
            $table->timestamps();
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE laundry_records ADD CONSTRAINT chk_laundry_weight CHECK (weight_kg > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('laundry_records');
    }
};
