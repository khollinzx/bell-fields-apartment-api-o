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
        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('payment_provider_id')->nullable();
            $table->foreign('payment_provider_id')->references('id')->on('payment_providers')->onDelete('set null');
        });
        \App\Models\Transaction::repo()->setPaymentIds();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign('transactions_payment_provider_id_foreign');
            $table->dropColumn('payment_provider_id');
        });
    }
};
