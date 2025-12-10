<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

// Controllers
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PayPalController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\FeedbackController;

use App\Models\Product;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => redirect('/login'));

/* AUTH */
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/verify-otp', [AuthController::class, 'showOtpPage'])->name('verify.otp.page');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('verify.otp');
Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('resend.otp');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

/* LOGOUT */
Route::post('/logout', function () {
    Session::flush();
    return redirect('/login')->with('success', 'Logged out');
})->name('logout');

/*
|--------------------------------------------------------------------------
| DASHBOARDS
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [AuthController::class, 'userDashboard'])->name('dashboard');
Route::get('/admin/dashboard', [AuthController::class, 'adminDashboard'])->name('admin.dashboard');

/*
|--------------------------------------------------------------------------
| PASSWORD RESET
|--------------------------------------------------------------------------
*/

Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'send'])->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['isAdmin'])->group(function () {

    // Products
    Route::get('/admin/products', [ProductController::class, 'index'])->name('admin.products.index');
    Route::get('/admin/products/create', [ProductController::class, 'create'])->name('admin.products.create');
    Route::post('/admin/products/store', [ProductController::class, 'store'])->name('admin.products.store');
    Route::get('/admin/products/{product}/edit', [ProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/admin/products/{product}/update', [ProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/admin/products/{product}', [ProductController::class, 'destroy'])->name('admin.products.destroy');

    // Users
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::post('/admin/users/{id}/status', [AdminUserController::class, 'updateStatus'])->name('admin.users.status');

    // Orders
    Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/admin/orders/{id}/edit', [AdminOrderController::class, 'edit'])->name('admin.orders.edit');
    Route::put('/admin/orders/{id}', [AdminOrderController::class, 'update'])->name('admin.orders.update');

    // Feedback Review
    Route::get('/admin/feedback', [FeedbackController::class, 'index'])->name('admin.feedback.index');
    Route::delete('/admin/feedback/{id}', [FeedbackController::class, 'destroy'])->name('admin.feedback.destroy');
});

/*
|--------------------------------------------------------------------------
| PRODUCTS
|--------------------------------------------------------------------------
*/

Route::get('/products', function () {
    $user = User::find(Session::get('user_id'));
    $products = Product::all();
    return view('user.products', compact('user', 'products'));
})->name('products.list');

Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

/*
|--------------------------------------------------------------------------
| CART
|--------------------------------------------------------------------------
*/

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

/*
|--------------------------------------------------------------------------
| CHECKOUT
|--------------------------------------------------------------------------
*/

Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
Route::post('/checkout/place-order', [CartController::class, 'placeOrder'])->name('checkout.placeOrder');

/*
|--------------------------------------------------------------------------
| PAYPAL
|--------------------------------------------------------------------------
*/

Route::get('/checkout/paypal', [PayPalController::class, 'checkoutPage'])->name('paypal.page');
Route::post('/paypal/create-order', [PayPalController::class, 'createOrder'])->name('paypal.create');
Route::post('/paypal/capture-order', [PayPalController::class, 'captureOrder'])->name('paypal.capture');
Route::get('/checkout-success', [PayPalController::class, 'success'])->name('paypal.success');

/*
|--------------------------------------------------------------------------
| RECEIPTS
|--------------------------------------------------------------------------
*/

Route::get('/receipt', [ReceiptController::class, 'latestReceipt'])->name('receipt.latest');

/*
|--------------------------------------------------------------------------
| USER ORDERS
|--------------------------------------------------------------------------
*/

Route::get('/orders', [OrderController::class, 'index'])->name('user.orders');
Route::get('/orders/{id}', [OrderController::class, 'track'])->name('user.order.track');
Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel'])->name('user.order.cancel');

/*
|--------------------------------------------------------------------------
| FEEDBACK SYSTEM (CLEAN + FINAL WORKING VERSION)
|--------------------------------------------------------------------------
|
| User clicks “Leave Feedback” for a specific ORDER ITEM
| example URL: /feedback/create/34 
| 34 = order_item_id
|
*/


// Show feedback form
Route::get('/feedback/create/{orderItemId}', [FeedbackController::class, 'create'])
    ->name('feedback.create');

// Store feedback
Route::post('/feedback/store', [FeedbackController::class, 'store'])
    ->name('feedback.store');


Route::get('/admin/feedback', [App\Http\Controllers\FeedbackController::class, 'index'])
    ->middleware('isAdmin')
    ->name('admin.feedback.index');

Route::delete('/admin/feedback/{id}', [App\Http\Controllers\FeedbackController::class, 'destroy'])
    ->middleware('isAdmin')
    ->name('admin.feedback.destroy');


    Route::get('/checkout/success', [PayPalController::class, 'success'])
    ->name('checkout.success');

Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

use App\Http\Controllers\AdminSalesController;

Route::get('/admin/sales', [AdminSalesController::class, 'index']);

Route::get('/about', function () {
    return view('user.about');
})->name('about');

use App\Http\Controllers\UserController;

Route::get('/profile', function () {
    return view('user.profile');
})->middleware('auth')->name('profile');

Route::put('/profile/update', [UserController::class, 'update'])
    ->middleware('auth')
    ->name('profile.update');



    Route::get('/admin/profile', function () {
    return view('admin.profile', ['user' => auth()->user()]);
});

Route::post('/admin/profile/update', [UserController::class, 'updateAdminProfile']);
