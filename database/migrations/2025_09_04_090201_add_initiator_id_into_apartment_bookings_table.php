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
        Schema::table('apartment_bookings', function (Blueprint $table) {
            $table->foreignId('initiator_id')->nullable()->after('apartment_id')->constrained('admins')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('apartment_bookings', function (Blueprint $table) {
            $table->dropForeign('apartment_bookings_initiator_id_foreign');
            $table->dropIndex('apartment_bookings_initiator_id_foreign');
            $table->dropColumn('initiator_id');
        });
    }
};
