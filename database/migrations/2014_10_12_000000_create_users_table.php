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
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('full_name');
            $table->string('username')->unique();
            $table->string('email')->unique();
            $table->string('phone')->unique();
            $table->string('password');
            $table->string('profile_photo')->nullable();
            
            // role (customer, vendor, rider, admin, superadmin) -> Spatie handles exact logic, but good to have enum/string fallback or just let spatie handle it.
            // As per design, it has role & status.
            $table->enum('role', ['customer', 'vendor', 'rider', 'admin', 'superadmin'])->default('customer');
            $table->enum('status', ['active', 'suspended', 'banned'])->default('active');
            
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('phone_verified_at')->nullable();
            
            $table->string('referral_code')->unique()->nullable();
            $table->foreignUuid('referred_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->rememberToken();
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip')->nullable();
            
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
