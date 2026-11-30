<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductMediaController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SiteContentController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Customer\CustomerAuthController;
use App\Http\Controllers\Customer\CustomerProfileController;
use App\Http\Controllers\Customer\EmailVerificationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductDetailController;
use App\Http\Middleware\EnsureAdminSession;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// ─── Autentikasi Customer ───────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [CustomerProfileController::class, 'show'])->name('customer.profile');
    Route::put('/profil', [CustomerProfileController::class, 'update'])->name('customer.profile.update');
    Route::put('/profil/password', [CustomerProfileController::class, 'updatePassword'])->name('customer.password.update');
    Route::get('/profil/pesanan/{order}/invoice', [CustomerProfileController::class, 'invoice'])->name('customer.orders.invoice');

    // Verifikasi Email Customer (Signed URL)
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware('signed')
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});
Route::get('/akun', fn () => redirect()->route('customer.profile'));

// Etalase Katalog Khusus
Route::get('/produk', [CatalogController::class, 'produk'])->name('produk.index');
Route::get('/jasa', [CatalogController::class, 'jasa'])->name('jasa.index');

Route::get('/produk/{slug}', [ProductDetailController::class, 'show'])->name('produk.show');
Route::post('/produk/{product}/review', [ProductDetailController::class, 'storeReview'])->name('produk.review');

// Login admin (diakses lewat double-klik logo di footer, bukan dari navbar)
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::prefix('admin')->name('admin.')->middleware(EnsureAdminSession::class)->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/produk', [ProductController::class, 'index'])->name('index');
    Route::any('/jasa/reorder', [ProductController::class, 'reorderJasa'])->name('jasa.reorder');
    Route::any('/barang/reorder', [ProductController::class, 'reorderBarang'])->name('barang.reorder');
    Route::get('/tambah', [ProductController::class, 'create'])->name('create');
    Route::post('/', [ProductController::class, 'store'])->name('store');

    // Konten (harus di atas wildcard {product})
    Route::get('/konten', [SiteContentController::class, 'edit'])->name('content.edit');
    Route::put('/konten', [SiteContentController::class, 'update'])->name('content.update');

    // Kategori
    Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/kategori/tambah', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/kategori', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/kategori/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/kategori/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Pesanan
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::put('/pesanan/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update_status');

    // Ulasan / Reviews
    Route::get('/ulasan', [ReviewController::class, 'index'])->name('reviews.index');
    Route::delete('/ulasan/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // ─── Media routes (before wildcard) ──────────────────────────────────────
    Route::post('/{product}/media/upload', [ProductMediaController::class, 'upload'])->name('media.upload');
    Route::delete('/{product}/media/{media}', [ProductMediaController::class, 'destroy'])->name('media.destroy');
    Route::post('/{product}/media/{media}/primary', [ProductMediaController::class, 'setPrimary'])->name('media.primary');
    Route::post('/{product}/media/reorder', [ProductMediaController::class, 'reorder'])->name('media.reorder');

    // Wildcard {product} di bawah
    Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
    Route::put('/{product}', [ProductController::class, 'update'])->name('update');
    Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
});

Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{product}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart', [CartController::class, 'view'])->name('cart.view');

// Checkout harus login terlebih dahulu
Route::middleware('auth')->group(function () {
    Route::get('/checkout/barang/{product}', [CheckoutController::class, 'beliSatu'])->name('checkout.barang');
    Route::get('/checkout/jasa/{product}', [CheckoutController::class, 'beliJasa'])->name('checkout.jasa');
    Route::get('/checkout/cart', [CheckoutController::class, 'beliKeranjang'])->name('checkout.cart');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
});

Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/checkout/failed/{order}', [CheckoutController::class, 'failed'])->name('checkout.failed');
Route::post('/webhook/xendit', [CheckoutController::class, 'webhook'])->name('checkout.webhook');
