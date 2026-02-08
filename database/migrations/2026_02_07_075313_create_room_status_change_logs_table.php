<?php

use App\Enums\RoomStatus;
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
        Schema::create('room_status_change_logs', function (Blueprint $table) {
            $table->id();
            $table->string('reason');
            $table->enum('from', array_column(RoomStatus::cases(), 'value'))->nullable();
            $table->enum('to', array_column(RoomStatus::cases(), 'value'));
            $table->foreignId('changed_by')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('for_room')
                ->constrained('rooms')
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
        Schema::dropIfExists('room_status_change_logs');
    }
};
