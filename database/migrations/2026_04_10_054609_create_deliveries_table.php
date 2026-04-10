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
        Schema::create('deliveries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('order_id')->unique()->constrained('orders')->cascadeOnDelete();
            $table->foreignUuid('rider_id')->constrained('riders')->cascadeOnDelete();
            
            $table->enum('status', ['assigned', 'en_route_vendor', 'picked_up', 'in_transit', 'delivered'])->default('assigned')->index();
            
            $table->decimal('rider_latitude', 10, 8)->nullable();
            $table->decimal('rider_longitude', 11, 8)->nullable();
            
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            
            $table->integer('delivery_attempts')->default(1);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
