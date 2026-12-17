<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('tickets', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Kis user ne ticket banaya
        $table->string('subject'); // Ticket ka unwan (e.g., Transfer Issue)
        $table->text('message'); // User ka masla
        $table->enum('status', ['open', 'in_progress', 'closed'])->default('open'); // Ticket ki halat
        $table->text('admin_reply')->nullable(); // Admin ka jawab
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('tickets');
}
};
