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
        Schema::create('shops', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('vendor_id')->constrained('vendors')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('google_place_id')->nullable();
            $table->string('phone')->nullable();
            $table->string('logo')->nullable();
            $table->string('cover_photo')->nullable();
            $table->integer('years_of_service')->nullable();
            $table->enum('status', ['pending', 'active', 'offline', 'suspended'])->default('pending')->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->timestamp('featured_until')->nullable();
            $table->json('operating_hours')->nullable();
            $table->string('bank_name')->nullable();
            $table->text('account_number')->nullable(); // stored encrypted
            $table->string('account_name')->nullable();
            $table->string('paystack_recipient_code')->nullable();
            $table->decimal('rating_average', 3, 2)->default(0);
            $table->integer('total_orders')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};
