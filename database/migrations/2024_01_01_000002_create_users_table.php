<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('customer_id')->unique()->nullable();  // OB-XXXXXX format
            $table->string('full_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('cnic', 13)->nullable();               // 13 digits
            $table->date('date_of_birth')->nullable();
            $table->text('address')->nullable();
            $table->string('password');
            $table->string('transaction_pin')->nullable();        // hashed PIN
            $table->foreignId('role_id')->default(1)->constrained('roles');
            $table->boolean('is_active')->default(true);
            $table->boolean('email_verified')->default(false);
            $table->rememberToken();
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip', 45)->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes for fast searching
            $table->index('email');
            $table->index('customer_id');
            $table->index('role_id');
        });

        // Password reset table (forgot password ke liye)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Sessions table (login sessions ke liye)
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};