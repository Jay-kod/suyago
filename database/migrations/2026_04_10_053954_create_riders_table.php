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
        Schema::create('riders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('plate_number')->nullable();
            $table->text('bike_details')->nullable();
            $table->string('id_document')->nullable();
            $table->enum('status', ['pending', 'active', 'offline', 'on_pickup', 'in_transit', 'suspended', 'banned'])->default('pending')->index();
            $table->boolean('is_available')->default(false)->index();
            $table->boolean('night_pricing_enabled')->default(false);
            $table->boolean('night_pricing_approved')->default(false);
            $table->string('bank_name')->nullable();
            $table->text('account_number')->nullable(); // encrypted
            $table->string('account_name')->nullable();
            $table->string('paystack_recipient_code')->nullable();
            $table->decimal('rating_average', 3, 2)->default(0);
            $table->integer('total_deliveries')->default(0);
            $table->integer('cancellations_today')->default(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riders');
    }
};
