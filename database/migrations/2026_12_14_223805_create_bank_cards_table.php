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
    Schema::create('bank_cards', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('account_id')->constrained('bank_accounts');
        $table->string('card_number_masked');   // 4821 **** **** 3092
        $table->string('cardholder_name');
        $table->string('expiry_month', 2);
        $table->string('expiry_year', 4);
        $table->string('cvv_hash');             // CVV hash me store (security)
        $table->enum('card_type', ['debit', 'virtual'])->default('debit');
        $table->enum('network', ['visa', 'mastercard'])->default('visa');
        $table->decimal('daily_limit', 15, 2)->default(5000);
        $table->boolean('is_frozen')->default(false);
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_cards');
    }
};
