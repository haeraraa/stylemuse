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
        Schema::create('payments', function (Blueprint $table) {
            $table->bigInteger('id', true);

            $table->bigInteger('order_id');

            $table->string('provider', 255);
            $table->string('payment_method', 50);
            $table->string('payment_channel', 255);

            $table->string('payment_reference', 255)->nullable()->unique();

            $table->string('provider_transaction_id', 255)->nullable();

            $table->text('payment_url')->nullable();
            $table->text('qr_code_url')->nullable();
            $table->string('va_number', 255)->nullable();

            $table->decimal('amount', 12, 2);

            $table->string('status', 50)->default('pending');

            $table->dateTime('expires_at')->nullable();
            $table->dateTime('paid_at')->nullable();

            $table->json('provider_response')->nullable();

            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            // Extra (not in the reference SQL)
            $table->unique(['provider', 'provider_transaction_id'], 'uq_provider_transaction');

            $table->foreign('order_id', 'payments_order_id_fkey')->references('id')->on('orders');
        });
        DatabaseChecks::add('payments', 'payments_payment_method_check', "payment_method IN ('qris', 'ewallet', 'virtual_account')");
        DatabaseChecks::add('payments', 'payments_amount_check', 'amount >= 0');
        DatabaseChecks::add('payments', 'payments_status_check', "status IN ('pending', 'paid', 'failed', 'expired', 'refunded')");

        Schema::create('payment_events', function (Blueprint $table) {
            $table->bigInteger('id', true);

            $table->bigInteger('payment_id')->nullable();

            $table->string('provider', 255);
            $table->string('provider_event_id', 255);
            $table->string('event_type', 255);

            $table->json('payload')->nullable();

            $table->string('processing_status', 50)->default('received');

            $table->dateTime('processed_at')->nullable();

            $table->dateTime('created_at')->useCurrent();

            // Extra (not in the reference SQL): webhook idempotency
            $table->unique(['provider', 'provider_event_id'], 'uq_provider_event');

            $table->foreign('payment_id', 'payment_events_payment_id_fkey')->references('id')->on('payments');
        });
        DatabaseChecks::add('payment_events', 'payment_events_status_check', "processing_status IN ('received', 'processed', 'failed')");

        Schema::create('shipments', function (Blueprint $table) {
            $table->bigInteger('id', true);

            $table->bigInteger('order_id');

            $table->string('courier', 255);
            $table->string('service', 255)->nullable();
            $table->string('service_code', 255)->nullable();

            $table->string('shipping_provider_reference', 255)->nullable()->unique('shipments_provider_ref_unique');

            $table->string('tracking_number', 255)->nullable();
            $table->text('tracking_url')->nullable();

            $table->decimal('shipping_cost', 12, 2)->default(0);

            $table->string('status', 50)->default('pending');

            $table->dateTime('shipped_at')->nullable();
            $table->dateTime('estimated_delivery_at')->nullable();
            $table->dateTime('delivered_at')->nullable();

            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('order_id', 'shipments_order_id_fkey')->references('id')->on('orders');
        });
        DatabaseChecks::add('shipments', 'shipments_shipping_cost_check', 'shipping_cost >= 0');
        DatabaseChecks::add('shipments', 'shipments_status_check', "status IN ('pending', 'booked', 'in_transit', 'delivered', 'failed', 'returned')");
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
        Schema::dropIfExists('payment_events');
        Schema::dropIfExists('payments');
    }
};
