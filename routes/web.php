<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\InventoryController as AdminInventoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ----- Public shop routes -----
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{product}', [ShopController::class, 'show'])->name('shop.show');

// ----- Dashboard -----
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

// ----- Authenticated customer routes -----
Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Fashion Profile
    Route::get('/my-fashion-profile', [UserProfileController::class, 'edit'])->name('fashion-profile.edit');
    Route::put('/my-fashion-profile', [UserProfileController::class, 'update'])->name('fashion-profile.update');

    // Addresses
    Route::resource('addresses', AddressController::class)->except(['show']);
    Route::patch('/addresses/{address}/set-default', [AddressController::class, 'setDefault'])->name('addresses.set-default');

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');

    // Shipping tariffs (RajaOngkir with static fallback)
    Route::get('/shipping/options', [ShippingController::class, 'options'])->name('shipping.options');

    // Orders (customer)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/confirm-received', [OrderController::class, 'confirmReceived'])->name('orders.confirm-received');
    Route::post('/orders/{order}/simulate-shipment', [OrderController::class, 'simulateShipmentProgress'])->name('orders.simulate-shipment');

    // Payments (Midtrans Snap & Sandbox)
    Route::post('/orders/{order}/pay', [PaymentController::class, 'pay'])->name('payment.pay');
    Route::post('/orders/{order}/payment/check-status', [PaymentController::class, 'checkStatus'])->name('payment.check-status');
    Route::get('/orders/{order}/payment/status', [PaymentController::class, 'status'])->name('payment.status');
    Route::get('/orders/{order}/payment-finish', [PaymentController::class, 'finish'])->name('payment.finish');
    Route::get('/orders/{order}/midtrans-sandbox', [PaymentController::class, 'sandboxCheckout'])->name('payment.sandbox-checkout');
    Route::post('/orders/{order}/simulate-success', [PaymentController::class, 'simulateSuccess'])->name('payment.simulate-success');
});

// Midtrans Public Webhook Notification Callback
Route::post('/webhook/midtrans', [PaymentController::class, 'webhook'])->name('payment.webhook');

// ----- Admin routes -----
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Products
    Route::resource('products', AdminProductController::class);

    // Categories
    Route::resource('categories', AdminCategoryController::class)->except(['create', 'show', 'edit']);

    // Orders
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::post('/orders/{order}/shipment/advance', [AdminOrderController::class, 'advanceShipment'])->name('orders.advance-shipment');
    Route::post('/orders/{order}/shipment/sync', [AdminOrderController::class, 'syncTracking'])->name('orders.sync-tracking');

    // Inventory
    Route::get('/inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
    Route::post('/inventory/{variant}/adjust', [AdminInventoryController::class, 'adjust'])->name('inventory.adjust');
});

require __DIR__.'/auth.php';
