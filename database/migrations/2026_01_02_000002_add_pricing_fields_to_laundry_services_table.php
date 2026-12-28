<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laundry_services', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false)->after('status');
            $table->string('pricing_type', 20)->default('per_kg')->after('is_featured');
            $table->decimal('extra_kg_price', 12, 2)->nullable()->after('pricing_type');
            $table->decimal('max_weight', 8, 2)->nullable()->after('extra_kg_price');
            $table->integer('package_weight')->nullable()->after('max_weight');
            $table->decimal('package_price', 12, 2)->nullable()->after('package_weight');
        });
    }

    public function down(): void
    {
        Schema::table('laundry_services', function (Blueprint $table) {
            $table->dropColumn([
                'is_featured',
                'pricing_type',
                'extra_kg_price',
                'max_weight',
                'package_weight',
                'package_price',
            ]);
        });
    }
};
