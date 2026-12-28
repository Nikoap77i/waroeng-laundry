<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\GalleryCategoryController as AdminGalleryCategoryController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\LaundryServiceController as AdminLaundryServiceController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PromotionController as AdminPromotionController;
use App\Http\Controllers\Admin\ServiceCategoryController as AdminServiceCategoryController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaundryServiceController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\TestimonialController;
use Illuminate\Support\Facades\Route;

// 1. Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/laundry-services', [LaundryServiceController::class, 'index'])->name('services.index');
Route::get('/queue', [QueueController::class, 'index'])->name('queue.index');
Route::get('/gallery', [GalleryController::class, 'index'])->name('galleries.index');
Route::get('/promotions', [PromotionController::class, 'index'])->name('promotions.index');
Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials.index');
Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');

// Keranjang & Checkout
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
Route::post('/cart/promo', [CartController::class, 'selectPromo'])->name('cart.promo');
Route::patch('/cart/{key}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{key}', [CartController::class, 'destroy'])->name('cart.destroy');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

// 2. Autentikasi Admin
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [AdminAuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('admin.login.submit');
});

// 3. Area Admin (auth + admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('service-categories', AdminServiceCategoryController::class)->except(['show']);
    Route::resource('laundry-services', AdminLaundryServiceController::class)->except(['show']);
    Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);
    Route::resource('gallery-categories', AdminGalleryCategoryController::class)->except(['show']);
    Route::resource('galleries', AdminGalleryController::class)->except(['show']);
    Route::resource('promotions', AdminPromotionController::class)->except(['show']);
    Route::resource('faq', AdminFaqController::class)->except(['show']);

    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::post('/orders/{order}/arrived', [AdminOrderController::class, 'markArrived'])->name('orders.arrived');
    Route::patch('/orders/{order}/expired', [AdminOrderController::class, 'markExpired'])->name('orders.expired');
    Route::patch('/orders/{order}/arrival', [AdminOrderController::class, 'updateArrival'])->name('orders.arrival.update');
    Route::patch('/orders/{order}/details/{orderDetail}', [AdminOrderController::class, 'updateDetailWeight'])->name('orders.details.update');
    Route::patch('/orders/{order}/pickup-delivery', [AdminOrderController::class, 'updatePickupDelivery'])->name('orders.pickup-delivery.update');
    Route::delete('/orders/{order}/pickup-delivery', [AdminOrderController::class, 'destroyPickupDelivery'])->name('orders.pickup-delivery.destroy');
});
