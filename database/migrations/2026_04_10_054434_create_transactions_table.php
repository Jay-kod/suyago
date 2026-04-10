<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('wallet_id')->constrained('wallets')->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            
            $table->enum('type', ['credit', 'debit', 'escrow', 'release', 'refund', 'commission', 'withdrawal'])->index();
            $table->decimal('amount', 12, 2);
            $table->enum('status', ['pending', 'available', 'frozen', 'withdrawn', 'refunded'])->index();
            
            $table->string('description');
            $table->string('reference')->nullable()->index(); // for tracking external/internal receipts
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
