<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The first version of `orders` held a single menu item per order. The mobile
 * app checks out a whole cart with delivery/pickup details, so orders are
 * rebuilt as a header (orders) + lines (order_items).
 * NOTE: this drops existing rows in `orders`.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('orders');

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('fulfillment_type')->default('delivery'); // delivery | pickup
            $table->string('customer_name');
            $table->string('phone');
            $table->string('address')->nullable();
            $table->string('notes')->nullable();
            $table->string('payment_method')->default('cod');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('total_price', 10, 2);
            $table->string('status')->default('pending'); // pending|preparing|ready|completed|cancelled
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('menu_item_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('size')->nullable();
            $table->string('milk')->nullable();
            $table->decimal('unit_price', 10, 2);
            $table->unsignedInteger('quantity');
            $table->decimal('line_total', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_item_id')->constrained()->cascadeOnDelete();
            $table->integer('quantity');
            $table->decimal('total_price', 10, 2);
            $table->string('customer_name')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }
};
