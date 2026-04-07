<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;

// ---------------------------
// Home & Landing
// ---------------------------
Route::get('/', function () {
    $indexPath = public_path('index.html');
    if (file_exists($indexPath)) {
        return file_get_contents($indexPath);
    }
    return view('welcome');
})->name('welcome');

Route::get('/home', [HomeController::class, 'index'])->name('home');

// ---------------------------
// Admin Auth
// ---------------------------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});

// ---------------------------
// Customer Auth
// ---------------------------
Route::get('/register', [CustomerAuthController::class, 'showRegisterForm'])->name('customer.register');
Route::post('/register', [CustomerAuthController::class, 'register'])->name('customer.register.post');

Route::get('/login', [CustomerAuthController::class, 'showLoginForm'])->name('customer.login');
Route::post('/login', [CustomerAuthController::class, 'login'])->name('customer.login.post');
Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('customer.logout');

// ---------------------------
// Public Customer Routes
// ---------------------------
Route::prefix('customer')->name('customer.')->group(function() {
    Route::get('/products', [ProductController::class, 'customerIndex'])->name('products.index');
});

// ---------------------------
// Customer Protected Routes
// ---------------------------
Route::middleware(['auth:web'])->prefix('customer')->name('customer.')->group(function() {
    Route::get('/', [\App\Http\Controllers\Customer\IndexController::class, 'index'])->name('index');
    Route::get('/dashboard', [\App\Http\Controllers\Customer\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [\App\Http\Controllers\Customer\ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [\App\Http\Controllers\Customer\ProfileController::class, 'update'])->name('profile.update');
    Route::post('/password', [\App\Http\Controllers\Customer\ProfileController::class, 'updatePassword'])->name('password.update');

    Route::get('/topup', [\App\Http\Controllers\Customer\TopUpController::class, 'index'])->name('topup');
    Route::post('/topup', [\App\Http\Controllers\Customer\TopUpController::class, 'store'])->name('topup.store');

    Route::get('/checkout', [\App\Http\Controllers\Customer\CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/process', [\App\Http\Controllers\Customer\CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/payment-methods', [\App\Http\Controllers\Customer\CheckoutController::class, 'paymentMethods'])->name('checkout.payment-methods');
    Route::get('/payment/methods', [\App\Http\Controllers\Customer\CheckoutController::class, 'paymentMethods'])->name('payment.methods');
    Route::get('/payment/{id}', [\App\Http\Controllers\Customer\CheckoutController::class, 'showPayment'])->name('payment');
    Route::get('/payment/{id}/status', [\App\Http\Controllers\Customer\CheckoutController::class, 'checkPaymentStatus'])->name('payment.status');

    Route::get('/history', [\App\Http\Controllers\Customer\HistoryController::class, 'index'])->name('history');
    Route::get('/history/{id}', [\App\Http\Controllers\Customer\HistoryController::class, 'show'])->name('history.show');
    Route::get('/history/{id}/details', [\App\Http\Controllers\Customer\HistoryController::class, 'details'])->name('history.details');
    Route::get('/history-refresh', [\App\Http\Controllers\Customer\HistoryController::class, 'refresh'])->name('history.refresh');
});

// ---------------------------
// Admin Protected Routes
// ---------------------------
Route::prefix('admin')->name('admin.')->middleware(['admin.auth:admin'])->group(function() {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/customer-website', fn() => view('admin.customer-website'))->name('customer-website');

    Route::resource('admins', AdminController::class);
    Route::resource('customers', CustomerController::class);
    Route::resource('orders', OrderController::class);
    Route::delete('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Products CRUD
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/digiflazz', [ProductController::class, 'digiflazz'])->name('digiflazz');
        Route::get('/digiflazz/create', [ProductController::class, 'createDigiflazz'])->name('digiflazz.create');
        Route::post('/digiflazz', [ProductController::class, 'storeDigiflazz'])->name('digiflazz.store');
        Route::get('/digiflazz/{product}/edit', [ProductController::class, 'editDigiflazz'])->name('digiflazz.edit');
        Route::put('/digiflazz/{product}', [ProductController::class, 'updateDigiflazz'])->name('digiflazz.update');
        Route::delete('/digiflazz/{product}', [ProductController::class, 'destroyDigiflazz'])->name('digiflazz.destroy');

        Route::get('/joki', [ProductController::class, 'joki'])->name('joki');
        Route::get('/joki/create', [ProductController::class, 'createJoki'])->name('joki.create');
        Route::post('/joki', [ProductController::class, 'storeJoki'])->name('joki.store');
        Route::get('/joki/{product}/edit', [ProductController::class, 'editJoki'])->name('joki.edit');
        Route::put('/joki/{product}', [ProductController::class, 'updateJoki'])->name('joki.update');
        Route::delete('/joki/{product}', [ProductController::class, 'destroyJoki'])->name('joki.destroy');

        Route::get('/akun', [ProductController::class, 'akun'])->name('akun');
        Route::get('/akun/create', [ProductController::class, 'createAkun'])->name('akun.create');
        Route::post('/akun', [ProductController::class, 'storeAkun'])->name('akun.store');
        Route::get('/akun/{product}/edit', [ProductController::class, 'editAkun'])->name('akun.edit');
        Route::put('/akun/{product}', [ProductController::class, 'updateAkun'])->name('akun.update');
        Route::delete('/akun/{product}', [ProductController::class, 'destroyAkun'])->name('akun.destroy');

        

        // General
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/', [ProductController::class, 'store'])->name('store');
        Route::get('/import', [ProductController::class, 'import'])->name('import');
        Route::post('/import', [ProductController::class, 'importStore'])->name('import.store');
        Route::get('/analytics', [ProductController::class, 'analytics'])->name('analytics');
        Route::get('/{product}', [ProductController::class, 'show'])->name('show');
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/{product}', [ProductController::class, 'update'])->name('update');
        Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
    });

    Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
});

// ---------------------------
// Payment Callbacks
// ---------------------------
Route::match(['get', 'post'], '/tripay/callback', [PaymentController::class, 'tripayCallback'])->name('tripay.callback');
Route::post('/digiflazz/callback', [PaymentController::class, 'digiflazzCallback'])->name('digiflazz.callback');
Route::post('/payment/trigger-digiflazz/{order}', [PaymentController::class, 'triggerDigiflazzManual'])->name('digiflazz.trigger');

// ---------------------------
// Customer Website / Public Pages
// ---------------------------
Route::get('/top-up', [ProductController::class, 'customerDigiflazz'])->name('customer.top-up');
Route::get('/top-up-games', [ProductController::class, 'customerDigiflazz'])->name('customer.top-up-games');
Route::get('/joki', [ProductController::class, 'customerJoki'])->name('customer.joki');

Route::get('/akun', [ProductController::class, 'customerAkun'])->name('customer.akun');
Route::get('/tentang-kami', function() { return view('customer.about'); })->name('customer.about');
Route::get('/tentang-kami/detail', function() { return view('customer.about-detail'); })->name('customer.about.detail');
Route::get('/faq', function() { return view('customer.faq'); })->name('customer.faq');
Route::get('/mobile-legends', fn() => redirect('https://lyzeestore.online/'))->name('customer.mobile-legends');
Route::get('/free-fire', fn() => redirect('https://lyzeestore.online/'))->name('customer.free-fire');
Route::get('/contact', fn() => redirect('https://lyzeestore.online/'))->name('customer.contact');
Route::get('/panduan', fn() => redirect('https://lyzeestore.online/'))->name('customer.panduan');
Route::get('/privacy', function() { return view('customer.privacy'); })->name('customer.privacy');
Route::get('/terms', fn() => redirect('https://lyzeestore.online/'))->name('customer.terms');
Route::get('/product/{id}', fn($id) => redirect('https://lyzeestore.online/'))->name('customer.product');
