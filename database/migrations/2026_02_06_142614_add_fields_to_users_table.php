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
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name');
            $table->string('last_name')->after('first_name');
            $table->string('phone_number')->nullable();
            $table->foreignId('added_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->boolean('is_system_active')->default(false);
            $table->foreignId('hotel_id')
                ->nullable()
                ->constrained('hotels')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['added_by']);
            $table->dropForeign(['hotel_id']);

            $table->dropColumn([
                'first_name',
                'last_name',
                'phone_number',
                'added_by',
                'is_system_active',
                'hotel_id'
            ]);
        });
    }
};
