<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Frontend\HomeController;
// Frontend Controllers//
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CustomerController;
use App\Http\Controllers\Frontend\ProductController as FrontendProductController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\PageController;

// Admin Controllers//
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\SupportController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';


/*
|--------------------------------------------------------------------------
| FRONTEND
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/product/{slug}', [FrontendProductController::class, 'show'])->name('product.show');

// Static / Information Pages
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms-of-service', [PageController::class, 'terms'])->name('terms');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactSubmit'])->name('contact.submit');

/*
|--------------------------------------------------------------------------
| CUSTOMER ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'customer'])->group(function () {
    // Cart
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/apply-coupon', [CheckoutController::class, 'applyCoupon'])->name('checkout.apply_coupon');
    Route::post('/checkout/place', [CheckoutController::class, 'place'])->name('checkout.place');
    Route::get('/checkout/payment-process/{order_number}', [CheckoutController::class, 'paymentProcess'])->name('checkout.payment_process');
    Route::post('/checkout/razorpay-verify/{order_number}', [CheckoutController::class, 'razorpayVerify'])->name('checkout.razorpay_verify');
    Route::get('/checkout/success/{order_number}', [CheckoutController::class, 'success'])->name('checkout.success');

    // Customer Dashboard Overview
    Route::get('/dashboard', [CustomerController::class, 'index'])->name('customer.dashboard');
    
    // Orders
    Route::get('/orders', [CustomerController::class, 'orders'])->name('customer.orders');
    Route::get('/orders/{id}', [CustomerController::class, 'orderShow'])->name('customer.orders.show');
    
    // Profile
    Route::get('/profile', [CustomerController::class, 'profile'])->name('customer.profile');
    Route::get('/profile/edit', [CustomerController::class, 'editProfile'])->name('customer.profile.edit');
    Route::post('/profile/update', [CustomerController::class, 'updateProfile'])->name('customer.profile.update');
    
    // Addresses
    Route::get('/addresses', [CustomerController::class, 'addresses'])->name('customer.addresses');
    Route::get('/addresses/create', [CustomerController::class, 'addAddress'])->name('customer.addresses.create');
    Route::post('/addresses', [CustomerController::class, 'storeAddress'])->name('customer.addresses.store');
    Route::get('/addresses/{id}/edit', [CustomerController::class, 'editAddress'])->name('customer.addresses.edit');
    Route::put('/addresses/{id}', [CustomerController::class, 'updateAddress'])->name('customer.addresses.update');
    Route::delete('/addresses/{id}', [CustomerController::class, 'deleteAddress'])->name('customer.addresses.delete');
    
    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('customer.wishlist');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::delete('/wishlist/remove', [WishlistController::class, 'remove'])->name('customer.wishlist.remove');
    
    // Notifications
    Route::get('/notifications', [CustomerController::class, 'notifications'])->name('customer.notifications');
    
    // Support Tickets
    Route::get('/support', [CustomerController::class, 'support'])->name('customer.support');
    Route::post('/support', [CustomerController::class, 'supportStore'])->name('customer.support.store');
    Route::get('/support/{id}', [CustomerController::class, 'supportShow'])->name('customer.support.show');
    Route::post('/support/{id}/reply', [CustomerController::class, 'supportReply'])->name('customer.support.reply');
    
    // Settings & Password & Account Deletion
    Route::get('/settings', [CustomerController::class, 'settings'])->name('customer.settings');
    Route::post('/settings/password', [CustomerController::class, 'changePasswordUpdate'])->name('customer.settings.password');
    Route::delete('/settings/account', [CustomerController::class, 'deleteAccount'])->name('customer.settings.delete');
});

 



/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('categories', CategoryController::class);
    Route::resource('subcategories', SubCategoryController::class);
    Route::resource('brands', BrandController::class);
    Route::resource('products', ProductController::class);
    
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/update-status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    
    Route::get('customers', [UserController::class, 'index'])->name('customers.index');
    Route::get('customers/{id}', [UserController::class, 'show'])->name('customers.show');
    Route::delete('customers/{id}', [UserController::class, 'destroy'])->name('customers.destroy');
    
    Route::resource('coupons', CouponController::class)->only(['index', 'store', 'destroy']);
    Route::resource('banners', BannerController::class)->only(['index', 'store', 'destroy']);
    
    Route::get('settings', [DashboardController::class, 'settings'])->name('settings.index');
    Route::post('settings', [DashboardController::class, 'updateSettings'])->name('settings.update');

    // Support Tickets
    Route::get('support', [SupportController::class, 'index'])->name('support.index');
    Route::get('support/{id}', [SupportController::class, 'show'])->name('support.show');
    Route::post('support/{id}/reply', [SupportController::class, 'reply'])->name('support.reply');
    Route::post('support/{id}/status', [SupportController::class, 'updateStatus'])->name('support.status');
    Route::delete('support/{id}', [SupportController::class, 'destroy'])->name('support.destroy');
});
