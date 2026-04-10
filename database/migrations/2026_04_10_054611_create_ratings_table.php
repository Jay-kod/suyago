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
        Schema::create('ratings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            
            $table->foreignUuid('reviewer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('reviewee_id')->constrained('users')->cascadeOnDelete();
            $table->string('reviewee_type'); // e.g. 'shop' or 'rider'
            
            $table->tinyInteger('stars')->unsigned()->index(); // 1 to 5
            $table->text('review_text')->nullable();
            
            $table->boolean('is_public')->default(true);
            $table->text('vendor_response')->nullable();
            $table->timestamp('vendor_responded_at')->nullable();
            
            $table->timestamp('edited_at')->nullable();
            $table->timestamp('edit_expires_at')->nullable(); // 30 mins after submit
            
            $table->timestamps();
            
            $table->index(['reviewee_id', 'reviewee_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
