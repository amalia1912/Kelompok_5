<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('order_id', 64)->unique();
            $table->unsignedInteger('amount');
            $table->enum('status', ['pending', 'paid', 'failed', 'expired'])->default('pending');
            $table->string('payment_type', 40)->nullable();   // dana, gopay, qris, bank_transfer, ...
            $table->string('transaction_id', 64)->nullable(); // id transaksi dari Midtrans
            $table->text('redirect_url')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->json('raw')->nullable();                  // respons terakhir dari Midtrans (audit)
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
