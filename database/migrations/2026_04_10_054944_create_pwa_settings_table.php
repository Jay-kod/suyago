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
        Schema::create('pwa_settings', function (Blueprint $table) {
            $table->id();
            $table->string('app_name')->default('SuyaGo');
            $table->string('short_name')->default('SuyaGo');
            $table->string('icon_192')->nullable();
            $table->string('icon_512')->nullable();
            $table->string('splash_screen')->nullable();
            $table->string('theme_color')->default('#FF6B00'); // Suya Orange
            $table->string('background_color')->default('#FFFFFF');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pwa_settings');
    }
};
