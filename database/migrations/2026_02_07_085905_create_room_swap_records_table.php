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
        Schema::create('room_swap_records', function (Blueprint $table) {
            $table->id();
            $table->string('reason');

            $table->foreignId('from')
                ->constrained('rooms')
                ->cascadeOnDelete();

            $table->foreignId('to')
                ->constrained('rooms')
                ->cascadeOnDelete();

            $table->foreignId('swapped_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('booking')
                ->constrained('bookings')
                ->cascadeOnDelete();

            $table->foreignId('hotel_id')
                ->constrained('hotels')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_swap_records');
    }
};
