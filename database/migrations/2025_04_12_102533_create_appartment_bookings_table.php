<?php

use App\Utils\Constants;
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
        Schema::create('apartment_bookings', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('apartment_id')->unsigned()->nullable();
            $table->bigInteger('user_id')->unsigned()->nullable();
            $table->string('check_in')->nullable();
            $table->string('check_out')->nullable();
            $table->string('remark')->nullable();
            $table->string('status')->default(Constants::PENDING);
            $table->integer('no_of_guest')->default(1);
            $table->double('apartment_amount')->default(0)->comment('apartment amount');
            $table->double('amount')->default(0)->comment('actual price * duration');
            $table->double('service_charge_fee')->default(0)->comment('service charge fee');
            $table->double('total_price')->default(0)->comment('(actual price * duration) + service charge fee'); // (actual price * duration) + service charge fee
            $table->integer('duration')->default(1);
            $table->timestamps();

            $table->foreign('apartment_id')->references('id')->on('apartments')->onDelete('SET NULL');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('SET NULL');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apartment_bookings');
    }
};
