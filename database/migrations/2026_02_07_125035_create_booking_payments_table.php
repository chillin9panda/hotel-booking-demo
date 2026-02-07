<?php

use App\Enums\PaymentMethod;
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
        Schema::create('booking_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('billing')
                ->constrained('booking_billings')
                ->cascadeOnDelete();
            $table->enum('method', array_column(PaymentMethod::cases(), 'value'));
            $table->double('amount');
            $table->boolean('is_complete');
            $table->foreignId('account')
                ->constrained('bank_accounts')
                ->cascadeOnDelete();
            $table->string('transaction_id');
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
        Schema::dropIfExists('booking_payments');
    }
};
