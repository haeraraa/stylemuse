<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentEvent;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CheckoutMidtransShippingTest extends TestCase
{
    use RefreshDatabase;

    protected function createCustomerWithCartAndAddress(): array
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $address = Address::create([
            'user_id' => $customer->id,
            'recipient_name' => 'Sari Dewi',
            'phone' => '081234567890',
            'province' => 'Jawa Barat',
            'city' => 'Bandung',
            'district' => 'Coblong',
            'postal_code' => '40132',
            'full_address' => 'Jl. Dago No. 10',
            'is_default' => true,
        ]);

        $category = Category::create([
            'name' => 'Dresses',
            'slug' => 'dresses',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Silk Wrap Dress',
            'price' => 350000,
            'status' => 'active',
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'size' => 'M',
            'color' => 'Rose',
            'sku' => 'SWD-M-ROSE',
            'stock' => 10,
            'min_stock' => 2,
        ]);

        $cart = $customer->getOrCreateCart();
        $cart->items()->create([
            'variant_id' => $variant->id,
            'quantity' => 1,
        ]);

        return [$customer, $address, $product, $variant];
    }

    public function test_cart_displays_expedition_options(): void
    {
        [$customer] = $this->createCustomerWithCartAndAddress();

        $response = $this->actingAs($customer)->get(route('cart.index'));

        $response->assertOk();
        $response->assertSee('Pilih Ekspedisi Pengiriman');
        $response->assertSee('JNE');
        $response->assertSee('J&amp;T Express', false);
        $response->assertSee('SiCepat');
        $response->assertSee('AnterAja');
    }

    public function test_checkout_saves_selected_courier_and_shipping_fee(): void
    {
        [$customer, $address] = $this->createCustomerWithCartAndAddress();

        $response = $this->actingAs($customer)->post(route('orders.checkout'), [
            'address_id' => $address->id,
            'shipping_option' => 'jnt_ez',
            'notes' => 'Tolong bungkus rapi',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('orders.show', $order));

        $this->assertSame('J&T Express', $order->shipping_provider);
        $this->assertSame('EZ (Reguler)', $order->shipping_service);
        $this->assertSame('ez', $order->shipping_service_code);
        $this->assertEquals(14000, (float) $order->shipping_fee);
        $this->assertEquals(350000, (float) $order->subtotal);
        $this->assertEquals(364000, (float) $order->total_amount);
    }

    public function test_midtrans_snap_and_sandbox_simulator_payment_flow(): void
    {
        [$customer, $address] = $this->createCustomerWithCartAndAddress();

        $this->actingAs($customer)->post(route('orders.checkout'), [
            'address_id' => $address->id,
            'shipping_option' => 'jne_reg',
        ]);

        $order = Order::first();

        // Force placeholder keys so local simulator mode runs deterministically
        config([
            'services.midtrans.server_key' => 'SB-Mid-server-placeholder',
            'services.midtrans.client_key' => 'SB-Mid-client-placeholder',
        ]);

        $payResponse = $this->actingAs($customer)->postJson(route('payment.pay', $order));
        $payResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('is_mock', true);

        $simResponse = $this->actingAs($customer)->post(route('payment.simulate-success', $order), [
            'channel' => 'BCA Virtual Account',
        ]);

        $simResponse->assertRedirect(route('orders.show', $order));

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('processing', $order->order_status);

        $payment = Payment::where('order_id', $order->id)->where('provider', 'midtrans')->first();
        $this->assertNotNull($payment);
        $this->assertSame('paid', $payment->status);
        $this->assertSame('virtual_account', $payment->payment_method);
        $this->assertSame('BCA Virtual Account', $payment->payment_channel);
        $this->assertDatabaseHas('payment_events', [
            'payment_id' => $payment->id,
            'provider' => 'midtrans',
            'event_type' => 'midtrans.sandbox.settlement',
        ]);
    }

    public function test_midtrans_live_snap_api_and_webhook_signature_verification(): void
    {
        [$customer, $address] = $this->createCustomerWithCartAndAddress();

        $this->actingAs($customer)->post(route('orders.checkout'), [
            'address_id' => $address->id,
            'shipping_option' => 'sicepat_best',
        ]);

        $order = Order::first();
        $serverKey = 'SB-Mid-server-TESTKEY123456';

        config([
            'services.midtrans.server_key' => $serverKey,
            'services.midtrans.client_key' => 'SB-Mid-client-TESTKEY123456',
            'services.midtrans.is_production' => false,
        ]);

        Http::fake([
            'app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-999',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-999',
            ], 201),
        ]);

        $payResponse = $this->actingAs($customer)->postJson(route('payment.pay', $order));
        $payResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('is_mock', false)
            ->assertJsonPath('snap_token', 'snap-token-999');

        // Invalid signature must be rejected
        $badWebhook = $this->postJson(route('payment.webhook'), [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => '372000.00',
            'signature_key' => 'invalid-signature',
            'transaction_status' => 'settlement',
        ]);
        $badWebhook->assertStatus(403);

        // Valid SHA-512 Midtrans signature
        $grossAmount = '372000.00';
        $statusCode = '200';
        $validSignature = hash('sha512', $order->order_number . $statusCode . $grossAmount . $serverKey);

        $goodWebhook = $this->postJson(route('payment.webhook'), [
            'transaction_id' => 'mt-tx-888',
            'order_id' => $order->order_number,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'signature_key' => $validSignature,
            'transaction_status' => 'settlement',
            'payment_type' => 'gopay',
        ]);

        $goodWebhook->assertOk()->assertJsonPath('status', 'success');

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('processing', $order->order_status);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'provider' => 'midtrans',
            'payment_method' => 'ewallet',
            'payment_channel' => 'GoPay',
            'status' => 'paid',
        ]);
        $this->assertSame(1, PaymentEvent::where('provider', 'midtrans')->count());
    }

    public function test_admin_shipped_creates_dummy_location_and_customer_sees_tracking_logs(): void
    {
        [$customer, $address] = $this->createCustomerWithCartAndAddress();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($customer)->post(route('orders.checkout'), [
            'address_id' => $address->id,
            'shipping_option' => 'jne_reg',
        ]);

        $order = Order::first();
        $order->update(['payment_status' => 'paid', 'order_status' => 'processing']);

        $this->actingAs($admin)->patch(route('admin.orders.update-status', $order), [
            'order_status' => 'shipped',
            'current_location' => 'Sorting Center JNE Jakarta (DC Cakung)',
        ]);

        $order->refresh()->load('shipment');
        $this->assertSame('shipped', $order->order_status);
        $this->assertNotNull($order->shipment);
        $this->assertSame('Sorting Center JNE Jakarta (DC Cakung)', $order->shipment->current_location);

        // Customer views order page and sees dummy location
        $viewResponse = $this->actingAs($customer)->get(route('orders.show', $order));
        $viewResponse->assertOk();
        $viewResponse->assertSee('Sorting Center JNE Jakarta (DC Cakung)');
        $viewResponse->assertSee('Riwayat Pelacakan Ekspedisi');

        // Customer advances dummy shipment location in sandbox mode
        config(['services.midtrans.is_production' => false]);
        $advanceResponse = $this->actingAs($customer)->post(route('orders.simulate-shipment', $order));
        $advanceResponse->assertRedirect();

        $order->refresh()->load('shipment');
        $this->assertSame('Transit Hub JNE Bandung', $order->shipment->current_location);
    }
}
