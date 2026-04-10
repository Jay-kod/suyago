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
        Schema::create('rider_zones', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('rider_id')->constrained('riders')->cascadeOnDelete();
            $table->string('area_name');
            $table->decimal('price_per_km', 10, 2);
            $table->decimal('night_price_per_km', 10, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rider_zones');
    }
};
