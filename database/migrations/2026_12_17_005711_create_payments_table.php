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

            $table->foreignId('order_id')
                ->unique()
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->enum('payment_method', [
                'cod',
                'qr'
            ]);

            $table->decimal('amount', 10, 2);

            $table->string('transaction_reference')
                ->nullable();

            $table->string('proof_image')->nullable();

            $table->enum('status', [
                'pending',
                'paid',
                'rejected'
            ])->default('pending');

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
