<?php

use App\Enums\BillingStatus;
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
        Schema::create('booking_billings', function (Blueprint $table) {
            $table->id();
            $table->string('reason');
            $table->foreignId('booking')
                ->constrained('bookings')
                ->cascadeOnDelete();
            $table->double('total_amount');
            $table->double('pending_amount');
            $table->double('paid_amount');
            $table->enum('status', array_column(BillingStatus::cases(), 'value'));
            $table->foreignId('added_by')
                ->constrained('users')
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
        Schema::dropIfExists('booking_billings');
    }
};
