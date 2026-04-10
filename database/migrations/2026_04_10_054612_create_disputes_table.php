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
        Schema::create('disputes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignUuid('raised_by')->constrained('users')->cascadeOnDelete();
            
            $table->enum('status', ['open', 'investigating', 'resolved', 'closed'])->default('open')->index();
            $table->enum('category', ['wrong_order', 'not_delivered', 'quality_issue', 'payment_issue', 'other'])->index();
            
            $table->text('description');
            
            $table->enum('resolution', ['full_refund', 'partial_refund', 'no_refund'])->nullable();
            $table->text('resolution_note')->nullable();
            
            $table->foreignUuid('resolved_by')->nullable()->constrained('users')->nullOnDelete(); // Admin ID
            $table->timestamp('resolved_at')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disputes');
    }
};
