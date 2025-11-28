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
        Schema::create('apartment_specifications', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('apartment_id')->unsigned()->nullable();
            $table->integer('no_of_bedroom')->default(0);
            $table->integer('no_of_bathroom')->default(0);
            $table->integer('no_of_sqft')->default(0);
            $table->boolean('has_laundry')->default(false);
            $table->boolean('has_gym')->default(false);
            $table->boolean('has_air_conditioning')->default(false);
            $table->boolean('has_wifi')->default(false);
            $table->boolean('has_kitchen')->default(false);
            $table->boolean('has_parking_space')->default(false);
            $table->boolean('has_swimming_pool')->default(false);
            $table->boolean('has_lounge')->default(false);
            $table->boolean('has_security')->default(false);
            $table->timestamps();

            $table->foreign('apartment_id')->references('id')->on('apartments')->onDelete('SET NULL');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apartment_specifications');
    }
};
