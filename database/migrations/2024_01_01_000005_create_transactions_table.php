<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 24)->unique(); // TXN-XXXXXXXXXXXX
            
            // Foreign Keys
            $table->foreignId('account_id')->constrained('bank_accounts');
            $table->foreignId('user_id')->constrained('users');
            
            $table->enum('type', [
                'deposit', 'withdrawal', 'transfer_in', 'transfer_out', 
                'bill_payment', 'fee', 'interest'
            ]);
            
            // Amounts
            $table->decimal('amount', 18, 2);
            $table->decimal('balance_before', 18, 2);
            $table->decimal('balance_after', 18, 2);
            
            $table->string('description')->nullable();
            $table->string('category')->nullable();
            $table->json('metadata')->nullable(); // Extra data store karne ke liye
            
            $table->enum('status', ['pending', 'completed', 'failed', 'reversed'])->default('completed');
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            // Indexes
            $table->index(['account_id', 'created_at']);
            $table->index('user_id');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};