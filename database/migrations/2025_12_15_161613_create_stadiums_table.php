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
        Schema::create('stadiums', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_user_id')->constrained('owners', 'user_id')->onDelete('cascade');
            $table->string('name', 150);
            $table->string('matricule', 100)->nullable();
            $table->integer('number_players');
            $table->integer('price_per_hour'); // in cents
            $table->json('images');
            $table->string('city');
            $table->decimal('latitude', 10, 8);  // Location latitude
            $table->decimal('longitude', 11, 8); // Location longitude
            $table->enum('surface_type', ['grass', 'ground']);
            $table->json('working_schedule');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stadiums');
    }
};
