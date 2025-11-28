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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('booking_id')->unsigned()->nullable();
            $table->bigInteger('apartment_id')->unsigned()->nullable();
            $table->bigInteger('user_id')->unsigned()->nullable();
            $table->bigInteger('user_booking_detail_id')->unsigned()->nullable();
            $table->string('reference_no');
            $table->string('invoice_no')->nullable();
            $table->string('provider');
            $table->double('amount');
            $table->string('status')->default('PENDING');
            $table->timestamps();

            $table->foreign('booking_id')->references('id')->on('apartment_bookings')->onDelete('SET NULL');
            $table->foreign('apartment_id')->references('id')->on('apartments')->onDelete('SET NULL');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('SET NULL');
            $table->foreign('user_booking_detail_id')->references('id')->on('user_booking_details')->onDelete('SET NULL');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
