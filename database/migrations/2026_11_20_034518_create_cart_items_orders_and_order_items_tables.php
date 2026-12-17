<?php

use App\Support\DatabaseChecks;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->bigInteger('id', true);

            $table->bigInteger('cart_id');
            $table->bigInteger('variant_id');

            $table->integer('quantity')->default(1);

            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            // Extra (not in the reference SQL): one row per variant per cart
            $table->unique(['cart_id', 'variant_id'], 'uq_cart_variant');

            $table->foreign('cart_id', 'cart_items_cart_id_fkey')->references('id')->on('carts');
            $table->foreign('variant_id', 'cart_items_variant_id_fkey')->references('id')->on('product_variants');
        });
        DatabaseChecks::add('cart_items', 'cart_items_quantity_check', 'quantity > 0');

        Schema::create('orders', function (Blueprint $table) {
            $table->bigInteger('id', true);

            $table->uuid('user_id');

            $table->string('order_number', 255)->unique();

            $table->string('recipient_name', 255);
            $table->string('phone', 50);

            $table->string('province', 255);
            $table->string('city', 255);
            $table->string('district', 255);
            $table->string('postal_code', 20);
            $table->text('full_address');
            $table->text('delivery_notes')->nullable();

            $table->string('shipping_provider', 255)->nullable();
            $table->string('shipping_service', 255)->nullable();
            $table->string('shipping_service_code', 255)->nullable();

            $table->decimal('shipping_fee', 12, 2)->default(0);

            $table->decimal('subtotal', 12, 2);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2);

            $table->string('payment_status', 50)->default('pending');
            $table->string('order_status', 50)->default('pending_payment');

            $table->text('notes')->nullable();

            $table->dateTime('placed_at')->useCurrent();
            $table->dateTime('paid_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();

            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('user_id', 'orders_user_id_fkey')->references('id')->on('profiles');
        });
        DatabaseChecks::add('orders', 'orders_shipping_fee_check', 'shipping_fee >= 0');
        DatabaseChecks::add('orders', 'orders_subtotal_check', 'subtotal >= 0');
        DatabaseChecks::add('orders', 'orders_discount_amount_check', 'discount_amount >= 0');
        DatabaseChecks::add('orders', 'orders_total_amount_check', 'total_amount >= 0');
        DatabaseChecks::add('orders', 'orders_payment_status_check', "payment_status IN ('pending', 'paid', 'failed', 'expired', 'refunded')");
        DatabaseChecks::add('orders', 'orders_order_status_check', "order_status IN ('pending_payment', 'processing', 'shipped', 'delivered', 'cancelled')");

        Schema::create('order_items', function (Blueprint $table) {
            $table->bigInteger('id', true);

            $table->bigInteger('order_id');
            $table->bigInteger('variant_id')->nullable();

            $table->string('product_name', 255);
            $table->string('size', 100);
            $table->string('color', 100);
            $table->string('sku_snapshot', 255)->nullable();

            $table->decimal('unit_price', 12, 2);
            $table->integer('quantity');
            $table->decimal('subtotal', 12, 2);

            $table->dateTime('created_at')->useCurrent();

            $table->foreign('order_id', 'order_items_order_id_fkey')->references('id')->on('orders');
            $table->foreign('variant_id', 'order_items_variant_id_fkey')->references('id')->on('product_variants');
        });
        DatabaseChecks::add('order_items', 'order_items_unit_price_check', 'unit_price >= 0');
        DatabaseChecks::add('order_items', 'order_items_quantity_check', 'quantity > 0');
        DatabaseChecks::add('order_items', 'order_items_subtotal_check', 'subtotal >= 0');
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('cart_items');
    }
};
