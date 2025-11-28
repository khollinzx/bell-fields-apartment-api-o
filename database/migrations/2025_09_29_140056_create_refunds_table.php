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
        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('apartment_id')->nullable();
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->unsignedBigInteger('initiator')->nullable();
            $table->unsignedBigInteger('payment_provider_id')->nullable();
            $table->unsignedBigInteger('bank_id')->nullable();
            $table->string('account_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('reason')->nullable();
            $table->double('cancellation_change')->default(0);
            $table->double('refundable_amount')->default(0);
            $table->string('status')->default(\App\Utils\Constants::PENDING);
            $table->timestamps();
            $table->foreign('bank_id')->references('id')->on('banks')->onDelete('set null');
            $table->foreign('apartment_id')->references('id')->on('apartments')->onDelete('set null');
            $table->foreign('payment_provider_id')->references('id')->on('payment_providers')->onDelete('set null');
            $table->foreign('booking_id')->references('id')->on('apartment_bookings')->onDelete('set null');
            $table->foreign('initiator')->references('id')->on('inventory_categories')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('refunds');
    }
};
