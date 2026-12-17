<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('account_number', 20)->unique(); // 14-digit account number
            $table->string('iban', 30)->unique()->nullable();
            
            // Foreign Keys
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('account_type_id')->constrained('account_types');
            
            $table->string('currency', 3)->default('USD');
            
            // Balances (Always use DECIMAL for money, never float)
            $table->decimal('available_balance', 18, 2)->default(0);
            $table->decimal('savings_balance', 18, 2)->default(0);
            $table->decimal('total_deposits', 18, 2)->default(0);
            $table->decimal('total_withdrawals', 18, 2)->default(0);
            $table->decimal('total_transfers', 18, 2)->default(0);
            
            $table->enum('status', ['pending', 'active', 'frozen', 'closed'])->default('pending');
            $table->boolean('is_primary')->default(false);
            $table->timestamp('opened_at')->nullable();
            $table->timestamps();

            // Indexes for fast searching
            $table->index('user_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bank_accounts');
    }
};