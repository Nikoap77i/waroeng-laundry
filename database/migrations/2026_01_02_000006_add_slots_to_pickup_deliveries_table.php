<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pickup_deliveries', function (Blueprint $table) {
            $table->enum('pickup_slot', ['pagi', 'siang', 'sore', 'malam'])->nullable()->after('pickup_date');
            $table->enum('delivery_slot', ['pagi', 'siang', 'sore', 'malam'])->nullable()->after('delivery_date');
        });
    }

    public function down(): void
    {
        Schema::table('pickup_deliveries', function (Blueprint $table) {
            $table->dropColumn(['pickup_slot', 'delivery_slot']);
        });
    }
};
