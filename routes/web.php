<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DisputeController;
use App\Http\Controllers\Admin\OrderMonitorController;
use App\Http\Controllers\Admin\StallController as AdminStallController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\ProductController as SellerProductController;
use App\Http\Controllers\Seller\RegisterController as SellerRegisterController;
use App\Http\Controllers\Seller\StallSettingsController;
use App\Http\Controllers\Seller\AnalyticsController as SellerAnalyticsController;
use App\Http\Controllers\Seller\PaymentsController as SellerPaymentsController;
use App\Http\Controllers\Seller\CouponController as SellerCouponController;
use App\Http\Controllers\Seller\CustomerController as SellerCustomerController;
use App\Http\Controllers\StallController;
use App\Http\Controllers\StallFollowController;
use App\Http\Controllers\StallReviewController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

// ─── Customer storefront ───────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

// Customer marketplace — public stall browsing (never super-admin)
Route::get('/stalls', [StallController::class, 'index'])->name('stalls.index');
Route::view('/demo-access', 'demo-access')->name('demo.access');

Route::get('/stalls/{slug}', [StallController::class, 'show'])->name('stalls.show');
Route::post('/stalls/{slug}/follow', [StallFollowController::class, 'toggle'])
    ->middleware('auth')->name('stalls.follow');
Route::post('/stalls/{slug}/reviews', [StallReviewController::class, 'store'])
    ->middleware('auth')->name('stalls.reviews.store');

// Seller onboarding — public registration (not inside auth seller group)
Route::get('/seller/apply', [SellerRegisterController::class, 'create'])->name('seller.apply');
Route::post('/seller/apply', [SellerRegisterController::class, 'store'])->name('seller.apply.store');
Route::redirect('/sell', '/seller/apply');
Route::redirect('/seller/register', '/seller/apply');

Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/search/autocomplete', [SearchController::class, 'autocomplete'])->name('search.autocomplete');
Route::post('/visual-search', [\App\Http\Controllers\VisualSearchController::class, 'search'])->name('visual.search');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/category/{slug}', [ProductController::class, 'category'])->name('products.category');
Route::post('/products/{product}/reviews', [ProductController::class, 'storeReview'])
    ->name('products.reviews.store')->middleware('auth');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/{cart}/save-for-later', [CartController::class, 'saveForLater'])->name('cart.save-for-later');
Route::post('/cart/{cart}/move-to-cart', [CartController::class, 'moveToCart'])->name('cart.move-to-cart');
Route::post('/cart/coupon/apply', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::delete('/cart/coupon/remove', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');

Route::middleware('auth')->group(function () {
    Route::post('/checkout/buy-now', [CheckoutController::class, 'buyNow'])->name('checkout.buy-now');
    Route::get('/seller/pending', [SellerRegisterController::class, 'pending'])->name('seller.pending');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.place-order');
    Route::get('/checkout/razorpay/{order}', [CheckoutController::class, 'razorpay'])->name('checkout.razorpay');
    Route::post('/checkout/verify/{order}', [CheckoutController::class, 'verifyPayment'])->name('checkout.verify');
    Route::get('/checkout/success/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/failure/{orderNumber}', [CheckoutController::class, 'failure'])->name('checkout.failure');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{orderNumber}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{orderNumber}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('/orders/{orderNumber}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
    Route::get('/orders/{orderNumber}/track', [OrderController::class, 'track'])->name('orders.track');

    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::delete('/wishlist/{wishlist}', [WishlistController::class, 'remove'])->name('wishlist.remove');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/profile/addresses', [ProfileController::class, 'addresses'])->name('profile.addresses');
    Route::post('/profile/addresses', [ProfileController::class, 'storeAddress'])->name('profile.addresses.store');
    Route::delete('/profile/addresses/{address}', [ProfileController::class, 'destroyAddress'])->name('profile.addresses.destroy');
});

// Legacy redirect
Route::redirect('/admin', '/super-admin');
Route::redirect('/admin/{any}', '/super-admin/{any}')->where('any', '.*');

// ─── Super Admin (platform owner only — no products, no storefront) ─
Route::middleware(['auth:super_admin', 'super_admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
    Route::redirect('/', '/super-admin/dashboard');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('seller-applications', [AdminStallController::class, 'applications'])->name('seller-applications.index');
    Route::get('seller-applications/{stall}', [AdminStallController::class, 'show'])->name('seller-applications.show');
    Route::post('seller-applications/{stall}/approve', [AdminStallController::class, 'approve'])->name('seller-applications.approve');
    Route::post('seller-applications/{stall}/reject', [AdminStallController::class, 'reject'])->name('seller-applications.reject');
    Route::get('verified-sellers', [AdminStallController::class, 'verified'])->name('verified-sellers.index');
    Route::get('verified-sellers/{stall}', [AdminStallController::class, 'show'])->name('verified-sellers.show');
    Route::get('seller-applications/{stall}/documents/{document}', [AdminStallController::class, 'document'])
        ->whereIn('document', ['aadhaar_front', 'aadhaar_back', 'shop_photo'])
        ->name('seller-applications.documents.show');
    // Backward-compatible read/review URLs for existing bookmarks and in-flight links.
    Route::get('sellers', [AdminStallController::class, 'applications'])->name('sellers.index');
    Route::get('sellers/{stall}', [AdminStallController::class, 'show'])->name('sellers.show');
    Route::post('sellers/{stall}/approve', [AdminStallController::class, 'approve'])->name('sellers.approve');
    Route::post('sellers/{stall}/reject', [AdminStallController::class, 'reject'])->name('sellers.reject');
    Route::redirect('stalls', '/super-admin/seller-applications');
    Route::redirect('stalls/{stall}', '/super-admin/seller-applications/{stall}');
    Route::get('orders-monitor', [OrderMonitorController::class, 'index'])->name('orders-monitor.index');
    Route::get('orders-monitor/{order}', [OrderMonitorController::class, 'show'])->name('orders-monitor.show');
    Route::get('disputes', [DisputeController::class, 'index'])->name('disputes.index');
    Route::patch('disputes/{dispute}', [DisputeController::class, 'update'])->name('disputes.update');
    Route::resource('coupons', AdminCouponController::class)->except(['show']);
    Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
});

// ─── Seller panel (approved sellers only) ──────────────────────────
Route::middleware(['auth:seller', 'role:seller', 'seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/analytics', [SellerAnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/revenue', [SellerPaymentsController::class, 'index'])->name('revenue.index');
    Route::redirect('/payments', '/seller/revenue')->name('payments.index');
    Route::resource('coupons', SellerCouponController::class)->except(['show']);
    Route::get('/customers', [SellerCustomerController::class, 'index'])->name('customers.index');
    Route::get('/kyc-status', [SellerRegisterController::class, 'pending'])->name('kyc-status');
    Route::get('/storefront', [StallSettingsController::class, 'edit'])->name('storefront.edit');
    Route::patch('/storefront', [StallSettingsController::class, 'update'])->name('storefront.update');
    Route::resource('products', SellerProductController::class)->except(['show']);
    Route::get('orders', [SellerOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [SellerOrderController::class, 'show'])->name('orders.show');
    Route::post('orders/{order}/accept', [SellerOrderController::class, 'accept'])->name('orders.accept');
    Route::post('orders/{order}/reject', [SellerOrderController::class, 'reject'])->name('orders.reject');
    Route::post('orders/{order}/cancel', [SellerOrderController::class, 'cancel'])->name('orders.cancel');
    Route::patch('orders/{order}/status', [SellerOrderController::class, 'updateStatus'])->name('orders.status');
    Route::patch('orders/{order}/tracking', [SellerOrderController::class, 'updateTracking'])->name('orders.tracking');
});
