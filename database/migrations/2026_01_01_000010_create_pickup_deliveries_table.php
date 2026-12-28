<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pickup_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained('orders')->cascadeOnDelete();
            $table->enum('service_type', ['pickup', 'delivery', 'pickup_delivery']);
            $table->text('pickup_address')->nullable();
            $table->text('delivery_address')->nullable();
            $table->dateTime('pickup_date')->nullable();
            $table->dateTime('delivery_date')->nullable();
            $table->string('pickup_status', 30)->nullable();
            $table->string('delivery_status', 30)->nullable();
            $table->decimal('pickup_fee', 12, 2)->default(0);
            $table->decimal('deliver_fee', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pickup_deliveries');
    }
};
