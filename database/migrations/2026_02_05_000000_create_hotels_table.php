<?php

use App\Enums\HotelStatus;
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
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->nullable(); // url firendly hotel name
            $table->string('address');
            $table->string('email')->nullable();
            $table->string('phone_number');
            $table->string('time_zone')->nullable();
            $table->string('logo_url')->nullable();
            $table->enum('status', array_column(HotelStatus::cases(), 'value'));
            $table->foreignId('added_by')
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
        Schema::dropIfExists('hotels');
    }
};
