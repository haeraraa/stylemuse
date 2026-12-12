<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Cart Items
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('cart_id');
            $table->unsignedBigInteger('variant_id');

            $table->integer('quantity')->default(1);

            $table->timestamps();

            $table->unique(
                ['cart_id', 'variant_id'],
                'uq_cart_variant'
            );

            $table->foreign('cart_id')
                ->references('id')
                ->on('carts')
                ->cascadeOnDelete();

            $table->foreign('variant_id')
                ->references('id')
                ->on('product_variants')
                ->restrictOnDelete();
        });

        // 2. Orders
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->uuid('user_id');

            $table->string('order_number', 50)->unique();

            // Informasi penerima
            $table->string('recipient_name', 100);
            $table->string('phone', 25);

            // Alamat pengiriman
            $table->string('province', 100);
            $table->string('city', 100);
            $table->string('district', 100);
            $table->string('postal_code', 10);
            $table->text('full_address');
            $table->text('delivery_notes')->nullable();

            // Informasi pengiriman
            $table->string('shipping_provider', 100)->nullable();
            $table->string('shipping_service', 100)->nullable();
            $table->string('shipping_service_code', 100)->nullable();

            $table->decimal('shipping_fee', 12, 2)->default(0);

            // Informasi harga
            $table->decimal('subtotal', 12, 2);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);

            // Status pesanan
            $table->string('payment_status', 50)->default('pending');
            $table->string('order_status', 50)->default('pending_payment');

            $table->text('notes')->nullable();

            // Waktu transaksi
            $table->timestamp('placed_at')->useCurrent();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('profiles')
                ->restrictOnDelete();
        });

        // 3. Order Items
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('variant_id')->nullable();

            // Snapshot produk ketika pesanan dibuat
            $table->string('product_name', 150);
            $table->string('size', 30);
            $table->string('color', 50);
            $table->string('sku_snapshot', 100)->nullable();

            $table->decimal('unit_price', 12, 2);
            $table->integer('quantity');
            $table->decimal('subtotal', 12, 2);

            $table->timestamp('created_at')->useCurrent();

            $table->foreign('order_id')
                ->references('id')
                ->on('orders')
                ->restrictOnDelete();

            $table->foreign('variant_id')
                ->references('id')
                ->on('product_variants')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('cart_items');
    }
};
