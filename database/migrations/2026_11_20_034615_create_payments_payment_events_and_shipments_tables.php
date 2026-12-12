<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Payments
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('order_id');

            $table->string('provider', 50);
            $table->string('payment_method', 50);
            $table->string('payment_channel', 100);

            $table->string('payment_reference', 150)
                ->nullable()
                ->unique('uq_payment_reference');

            $table->string('provider_transaction_id', 150)->nullable();

            $table->text('payment_url')->nullable();
            $table->text('qr_code_url')->nullable();
            $table->string('va_number', 100)->nullable();

            $table->decimal('amount', 12, 2);

            $table->string('status', 50)->default('pending');

            $table->timestamp('expires_at')->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->json('provider_response')->nullable();

            $table->timestamps();

            $table->unique(
                ['provider', 'provider_transaction_id'],
                'uq_provider_transaction'
            );

            $table->foreign('order_id')
                ->references('id')
                ->on('orders')
                ->restrictOnDelete();
        });

        // 2. Payment Events
        Schema::create('payment_events', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('payment_id')->nullable();

            $table->string('provider', 50);
            $table->string('provider_event_id', 150);
            $table->string('event_type', 100);

            $table->json('payload')->nullable();

            $table->string('processing_status', 50)
                ->default('received');

            $table->timestamp('processed_at')->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->unique(
                ['provider', 'provider_event_id'],
                'uq_provider_event'
            );

            $table->foreign('payment_id')
                ->references('id')
                ->on('payments')
                ->nullOnDelete();
        });

        // 3. Shipments
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('order_id');

            $table->string('courier', 100);
            $table->string('service', 100)->nullable();
            $table->string('service_code', 100)->nullable();

            $table->string('shipping_provider_reference', 150)
                ->nullable()
                ->unique();

            $table->string('tracking_number', 150)->nullable();
            $table->text('tracking_url')->nullable();

            $table->decimal('shipping_cost', 12, 2)->default(0);

            $table->string('status', 50)->default('pending');

            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('estimated_delivery_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            $table->timestamps();

            $table->foreign('order_id')
                ->references('id')
                ->on('orders')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
        Schema::dropIfExists('payment_events');
        Schema::dropIfExists('payments');
    }
};
