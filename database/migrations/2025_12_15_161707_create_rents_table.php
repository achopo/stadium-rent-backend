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
        Schema::create('rents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('stadium_id')->constrained('stadiums')->onDelete('cascade');
            $table->foreignId('manager_user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('rent_datetime');
            $table->enum('status', ['reserved', 'pending', 'played', 'no_show', 'annulled'])->default('reserved');
            $table->string('external_client_name', 150)->nullable();
            $table->string('external_client_phone', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rents');
    }
};
