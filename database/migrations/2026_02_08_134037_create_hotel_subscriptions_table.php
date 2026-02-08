<?php

use App\Enums\HotelBillingCycle;
use App\Enums\HotelSubscriptionStatus;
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
        Schema::create('hotel_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')
                ->constrained('hotels')
                ->cascadeOnDelete();
            $table->double('amount_per_cycle');
            $table->enum(
                'billing_cycle',
                array_column(HotelBillingCycle::cases(), 'value')
            );
            $table->integer('billing_cycle_unit');
            $table->date('next_billing');
            $table->enum(
                'status',
                array_column(HotelSubscriptionStatus::cases(), 'value')
            );
            $table->foreignId('created_by')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotel_subscriptions');
    }
};
