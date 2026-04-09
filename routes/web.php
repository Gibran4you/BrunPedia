<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Seller\BookController as SellerBookController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (Landing Page & Authentication)
|--------------------------------------------------------------------------
*/

// Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');

// About & Contact Pages
Route::get('/about', [LandingController::class, 'about'])->name('about');
Route::get('/contact', [LandingController::class, 'contact'])->name('contact');
Route::post('/contact', [LandingController::class, 'sendContact'])->name('contact.send');

// Authentication Routes (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'store']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| KATALOG ROUTES (Public cataloging - no auth required)
|--------------------------------------------------------------------------
*/

Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog/{id}', [KatalogController::class, 'show'])->name('katalog.show');

// Keep backward compatibility with /books routes
Route::get('/books', [KatalogController::class, 'index'])->name('books.index');
Route::get('/books/{id}', [KatalogController::class, 'show'])->name('books.show');

/*
|--------------------------------------------------------------------------
| USER AREA (Protected by auth + role:user middleware)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:user'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Shopping Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{bookId}', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/{cartItemId}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItemId}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/cart/count', [CartController::class, 'count']); // AJAX endpoint

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'processCheckout'])->name('checkout.process');
    Route::get('/checkout/confirmation/{orderId}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');

    // Payment
    Route::get('/orders/{orderId}/payment', [PaymentController::class, 'showPayment'])->name('payment.show');
    Route::put('/orders/{orderId}/payment', [PaymentController::class, 'processPayment'])->name('payment.process');
    Route::get('/orders/{orderId}/payment/confirmation', [PaymentController::class, 'confirmation'])->name('payment.confirmation');

    // Orders
    Route::get('/orders', [DashboardController::class, 'orders'])->name('orders.index');
    Route::get('/orders/{orderId}', [DashboardController::class, 'orderDetail'])->name('orders.show');

    // Wishlist
    Route::get('/wishlist', [DashboardController::class, 'wishlist'])->name('wishlist.index');
    Route::post('/wishlist/{bookId}', [DashboardController::class, 'toggleWishlist'])->name('wishlist.toggle');
    Route::delete('/wishlist/{wishlistId}', [DashboardController::class, 'removeWishlist'])->name('wishlist.remove');

    // Reviews
    Route::post('/reviews/{bookId}', [DashboardController::class, 'storeReview'])->name('reviews.store');
    Route::delete('/reviews/{reviewId}', [DashboardController::class, 'destroyReview'])->name('reviews.destroy');

    // Profile
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile.index');
    Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/change-password', [DashboardController::class, 'changePassword'])->name('profile.change-password');
});

/*
|--------------------------------------------------------------------------
| SELLER AREA (Protected by auth + role:seller middleware)
|--------------------------------------------------------------------------
*/

Route::prefix('seller')->middleware(['auth', 'role:seller'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('seller.dashboard');

    // Kelola Buku
    Route::get('/books', [SellerBookController::class, 'index'])->name('seller.books.index');
    Route::get('/books/create', [SellerBookController::class, 'create'])->name('seller.books.create');
    Route::post('/books', [SellerBookController::class, 'store'])->name('seller.books.store');
    Route::get('/books/{id}/edit', [SellerBookController::class, 'edit'])->name('seller.books.edit');
    Route::put('/books/{id}', [SellerBookController::class, 'update'])->name('seller.books.update');
    Route::delete('/books/{id}', [SellerBookController::class, 'destroy'])->name('seller.books.destroy');

    // Pesanan
    Route::get('/orders', [SellerOrderController::class, 'index'])->name('seller.orders.index');

    // Profile
    Route::get('/profile', [SellerDashboardController::class, 'profile'])->name('seller.profile.index');

    // Laporan
    Route::get('/reports', [SellerDashboardController::class, 'reports'])->name('seller.reports.index');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (Protected by auth + role:admin middleware)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard.alt');

    // Manajemen Buku
    Route::get('/books', [AdminController::class, 'booksIndex'])->name('admin.books.index');

    // Manajemen Order
    Route::get('/orders', [AdminController::class, 'ordersIndex'])->name('admin.orders.index');

    // Manajemen User
    Route::get('/users', [AdminController::class, 'usersIndex'])->name('admin.users.index');

    // Manajemen Penjual
    Route::get('/sellers', [AdminController::class, 'sellersIndex'])->name('admin.sellers.index');

    // Laporan
    Route::get('/reports', [AdminController::class, 'reportsIndex'])->name('admin.reports.index');

    // Pengaturan
    Route::get('/settings', [AdminController::class, 'settingsIndex'])->name('admin.settings.index');

    // ====== API ENDPOINTS FOR INTERACTIVE FEATURES ======

    // Books API
    Route::prefix('api')->group(function () {
        Route::post('/books/search', [AdminController::class, 'searchBooks']);
        Route::get('/books/{id}', [AdminController::class, 'getBook']);
        Route::post('/books', [AdminController::class, 'storeBook']);
        Route::put('/books/{id}', [AdminController::class, 'updateBook']);
        Route::delete('/books/{id}', [AdminController::class, 'deleteBook']);

        // Users API
        Route::post('/users/search', [AdminController::class, 'searchUsers']);
        Route::get('/users/{id}', [AdminController::class, 'getUser']);
        Route::put('/users/{id}', [AdminController::class, 'updateUser']);
        Route::delete('/users/{id}', [AdminController::class, 'deleteUser']);
        Route::post('/users/{id}/promote', [AdminController::class, 'promoteUser']);
        Route::post('/users/{id}/promote-seller', [AdminController::class, 'promoteUserToSeller']);
        Route::post('/users/{id}/demote', [AdminController::class, 'demoteUser']);

        // Orders API
        Route::post('/orders/search', [AdminController::class, 'searchOrders']);
        Route::get('/orders/{id}', [AdminController::class, 'getOrder']);
        Route::put('/orders/{id}', [AdminController::class, 'updateOrder']);

        // Reports API
        Route::get('/reports', [AdminController::class, 'apiReports']);
    });
});

/*
|--------------------------------------------------------------------------
| DEBUG ROUTES (Development Only)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/debug.php';
