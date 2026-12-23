<?php

use App\Http\Controllers\AiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\TemplateController as AdminTemplateController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CommunityController as AdminCommunityController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/templates', [TemplateController::class, 'index'])->name('templates.index');
Route::get('/templates/{template}', [TemplateController::class, 'show'])->name('templates.show');
Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');
Route::post('/webhooks/sepay', [PaymentWebhookController::class, 'sepay'])->middleware('throttle:120,1')->name('webhooks.sepay');
Route::view('/privacy', 'legal.privacy')->name('privacy');
Route::view('/terms', 'legal.terms')->name('terms');
Route::view('/about', 'about')->name('about');
Route::get('/community', [CommunityController::class, 'index'])->name('community.index');
Route::view('/contact', 'contact')->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

Route::middleware('guest')->group(function () {
    Route::view('/register', 'auth.register')->name('register');
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/forgot-password', 'auth.forgot')->name('password.request');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');

    Route::middleware('throttle:6,1')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
        Route::post('/forgot-password', [PasswordResetController::class, 'send'])->name('password.email');
        Route::post('/reset-password', [PasswordResetController::class, 'update'])->name('password.update');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
    Route::view('/profile', 'account.profile')->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::resource('cvs', CvController::class)->except('show');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{template}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/{template}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/status', [OrderController::class, 'status'])->name('orders.status');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
    Route::get('/cvs/{cv}/ai', [AiController::class, 'show'])->name('ai.show');
    Route::post('/cvs/{cv}/ai', [AiController::class, 'run'])->middleware('throttle:5,1')->name('ai.run');
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/{template}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::post('/templates/{template}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::put('/profile/avatar', [ProfileController::class, 'avatar'])->name('profile.avatar');
    Route::post('/cvs/{cv}/duplicate', [CvController::class, 'duplicate'])->name('cvs.duplicate');
    Route::get('/seller', [SellerController::class, 'index'])->name('seller.index');
    Route::post('/seller/apply', [SellerController::class, 'apply'])->name('seller.apply');
    Route::get('/seller/listings/create', [SellerController::class, 'createListing'])->name('seller.listings.create');
    Route::post('/seller/listings', [SellerController::class, 'storeListing'])->name('seller.listings.store');
    Route::delete('/seller/listings/{listing}', [SellerController::class, 'destroyListing'])->name('seller.listings.destroy');
    Route::get('/purchases', [CommunityController::class, 'purchases'])->name('community.purchases');
    Route::get('/purchases/{order}', [CommunityController::class, 'orderShow'])->name('community.orders.show');
    Route::post('/purchases/{order}/claim', [CommunityController::class, 'claim'])->name('community.claim');
    Route::post('/community/{listing}/buy', [CommunityController::class, 'buy'])->name('community.buy');
    Route::post('/designs/ai', [DesignController::class, 'ai'])->middleware('throttle:12,1')->name('designs.ai');
    Route::get('/designs/import/{cv}', [DesignController::class, 'importCv'])->name('designs.import');
    Route::resource('designs', DesignController::class)->except('show');
    Route::get('/seller/designs/create', [SellerController::class, 'createDesignListing'])->name('seller.designs.create');
    Route::post('/seller/designs', [SellerController::class, 'storeDesignListing'])->name('seller.designs.store');
    Route::post('/designs/{design}/duplicate', [DesignController::class, 'duplicate'])->name('designs.duplicate');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::get('/community/{listing}', [CommunityController::class, 'show'])->name('community.show');

Route::middleware(['auth', EnsureAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::put('/orders/{order}', [AdminController::class, 'approve'])->name('orders.approve');
    Route::put('/users/{user}/block', [AdminController::class, 'toggleBlock'])->name('users.block');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/reviews', [AdminController::class, 'reviews'])->name('reviews');
    Route::delete('/reviews/{review}', [AdminController::class, 'destroyReview'])->name('reviews.destroy');
    Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions');
    Route::get('/messages', [AdminController::class, 'messages'])->name('messages');
    Route::resource('categories', CategoryController::class)->only('index', 'store', 'destroy');
    Route::resource('plans', PlanController::class)->except('show', 'create');
    Route::resource('templates', AdminTemplateController::class)->except('show', 'create');
    Route::get('/community', [AdminCommunityController::class, 'index'])->name('community');
    Route::put('/community/sellers/{profile}/{decision}', [AdminCommunityController::class, 'sellerDecision'])->name('community.sellers.decide');
    Route::put('/community/listings/{listing}/{decision}', [AdminCommunityController::class, 'listingDecision'])->name('community.listings.decide');
    Route::put('/community/orders/{order}/approve', [AdminCommunityController::class, 'approveOrder'])->name('community.orders.approve');
});
