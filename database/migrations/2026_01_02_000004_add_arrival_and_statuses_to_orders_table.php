<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dateTime('arrival_at')->nullable()->after('notes');
            $table->dateTime('arrived_at')->nullable()->after('arrival_at');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('Pending', 'Confirmed', 'Processing', 'Completed', 'Cancelled', 'Expired') NOT NULL DEFAULT 'Pending'");
        } else {
            Schema::table('orders', function (Blueprint $table) {
                $table->string('status', 30)->default('Pending')->change();
            });
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('Pending', 'Confirmed', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Pending'");
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['arrival_at', 'arrived_at']);
        });
    }
};
