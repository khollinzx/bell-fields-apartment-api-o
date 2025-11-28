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
        Schema::create('apartment_videos', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('apartment_id')->unsigned()->nullable();
            $table->longText('url')->nullable();
            $table->timestamps();

            $table->foreign('apartment_id')->references('id')->on('apartments')->onDelete('SET NULL');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apartment_videos');
    }
};
