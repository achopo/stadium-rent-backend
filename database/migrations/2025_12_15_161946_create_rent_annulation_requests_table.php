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
        Schema::create('rent_annulation_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rent_id')->constrained('rents')->onDelete('cascade');
            $table->foreignId('manager_user_id')->constrained('users')->onDelete('cascade');
            $table->timestamp('requested_datetime');
            $table->text('description');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rent_annulation_requests');
    }
};
