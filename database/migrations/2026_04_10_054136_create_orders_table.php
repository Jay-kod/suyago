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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique(); // e.g. SG-DATE-TIME-NUMBER
            $table->foreignUuid('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('shop_id')->constrained('shops')->cascadeOnDelete();
            $table->foreignUuid('rider_id')->nullable()->constrained('riders')->nullOnDelete();
            
            $table->enum('status', [
                'pending_payment', 'payment_confirmed', 'vendor_notified', 'vendor_accepted',
                'vendor_rejected', 'preparing', 'order_ready', 'rider_assigned', 'rider_en_route',
                'picked_up', 'in_transit', 'delivered', 'confirmed', 'disputed', 'completed',
                'cancelled', 'refunded'
            ])->default('pending_payment')->index();

            $table->decimal('subtotal', 10, 2);
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('night_surcharge', 10, 2)->default(0);
            $table->decimal('commission_amount', 10, 2)->default(0);
            $table->decimal('commission_rate', 5, 2)->default(5.00);
            $table->decimal('total_amount', 10, 2);
            
            $table->text('special_instructions')->nullable();
            $table->text('delivery_address');
            $table->decimal('delivery_latitude', 10, 8)->nullable();
            $table->decimal('delivery_longitude', 11, 8)->nullable();
            $table->decimal('distance_km', 8, 2)->nullable();
            
            $table->boolean('is_scheduled')->default(false);
            $table->timestamp('scheduled_for')->nullable();
            $table->boolean('is_night_order')->default(false);
            
            $table->string('payment_method')->nullable(); // card, transfer, etc.
            $table->string('payment_reference')->nullable();
            
            $table->timestamp('escrow_released_at')->nullable();
            $table->timestamp('vendor_notified_at')->nullable();
            $table->timestamp('rider_assigned_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            
            $table->string('cancellation_reason')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
