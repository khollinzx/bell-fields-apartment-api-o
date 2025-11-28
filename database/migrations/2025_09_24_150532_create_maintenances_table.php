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
        Schema::create('maintenances', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('apartment_id')->nullable();
            $table->unsignedBigInteger('condition_category_id')->nullable();
            $table->unsignedBigInteger('priority_category_id')->nullable();
            $table->double('amount');
            $table->text('issue');
            $table->timestamps();
            $table->foreign('apartment_id')->references('id')->on('apartments')->onDelete('set null');
            $table->foreign('condition_category_id')->references('id')->on('condition_categories')->onDelete('set null');
            $table->foreign('priority_category_id')->references('id')->on('priority_categories')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenances');
    }
};
