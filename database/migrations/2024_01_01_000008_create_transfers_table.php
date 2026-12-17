<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 24)->unique();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('sender_account_id')->constrained('bank_accounts');
            $table->foreignId('receiver_id')->constrained('users');
            $table->foreignId('receiver_account_id')->constrained('bank_accounts');
            $table->decimal('amount', 18, 2);
            $table->string('purpose')->nullable();
            $table->enum('status', ['completed', 'failed'])->default('completed');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transfers');
    }
};