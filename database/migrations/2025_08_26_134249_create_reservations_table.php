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
        Schema::create('reservations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamps();
            $table->date('date_reservation');
            $table->time('time_reservation');

            $table->enum('status',['confirmed', 'pending', 'canceled'])->default('pending');

            $table->foreignUuid('user_id')->constrained('user')->onDelete('cascade');
            $table->foreignUuid('table_id')->constrained('table')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
