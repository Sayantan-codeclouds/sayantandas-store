<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentsController;
use App\Http\Controllers\VideosController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\CounterController;

Route::get('/counter', [CounterController::class, 'hit']);
Route::get('/counter-show', [CounterController::class, 'show']);

/*
|--------------------------------------------------------------------------
| Auth / Password Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

/*
|--------------------------------------------------------------------------
| Admin Controllers
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminCouponController;
use App\Http\Controllers\Admin\AdminVideoController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\AdminSettingController;

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('home');
});

/*
|--------------------------------------------------------------------------
| Static Pages
|--------------------------------------------------------------------------
*/
Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/refund-policy', 'pages.refund')->name('refund.policy');

/*
|--------------------------------------------------------------------------
| Contact
|--------------------------------------------------------------------------
*/
Route::get('/contact', [ContactController::class, 'show'])
    ->name('contact.show');

Route::post('/contact', [ContactController::class, 'submit'])
    ->name('contact.submit')
    ->middleware('throttle:6,1');

/*
|--------------------------------------------------------------------------
| Guest Routes (Login / Register / Password Reset)
|--------------------------------------------------------------------------
*/
Route::middleware('redirectIfAuth')->group(function () {

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'postregister'])
        ->name('register.post');

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'postLogin'])
        ->name('login.post');

    // Forgot Password
    Route::get('/forgot-password', [ForgotPasswordController::class, 'show'])
        ->name('password.request');

    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
        ->name('password.email');

    // Reset Password
    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])
        ->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Payments
    Route::get('/payments', [PaymentsController::class, 'index'])
        ->name('payments.index');

    Route::post('/payment/create-order', [PaymentController::class, 'createOrder'])
        ->name('payment.create');

    Route::post('/payment/verify', [PaymentController::class, 'verifyPayment'])
        ->name('payment.verify');

    Route::get('/payments/{payment}/invoice', [PaymentController::class, 'generateInvoicePdf'])
        ->name('payments.invoice');

    Route::get('/payments/{payment}/invoice/download', [PaymentController::class, 'downloadInvoice'])
        ->name('payments.invoice.download');

    Route::post('/payments/{payment}/resend-invoice', [PaymentController::class, 'resendInvoice'])
        ->name('payments.resendInvoice');

    // Videos
    Route::get('/videos', [VideosController::class, 'index'])
        ->name('videos.index');

    // Profile
    Route::get('/profile', [AuthController::class, 'profile'])
        ->name('profile');

    Route::post('/profile', [AuthController::class, 'updateProfile'])
        ->name('profile.update');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

/*
|--------------------------------------------------------------------------
| Coupon Apply (User)
|--------------------------------------------------------------------------
*/
Route::post('/coupon-apply', [CouponController::class, 'apply'])
    ->name('coupon.apply')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| Admin Authentication
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->middleware('guest')
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->middleware('guest')
    ->name('admin.login.submit');

/*
|--------------------------------------------------------------------------
| Admin Core (Dashboard & Users)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

        // Users
        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('admin.users');

        Route::get('/users/expiring', [AdminUserController::class, 'expiring'])
            ->name('admin.users.expiring');

        Route::get('/users/expired', [AdminUserController::class, 'expired'])
            ->name('admin.users.expired');

        Route::post('/users/{user}/toggle-admin', [AdminUserController::class, 'toggleAdmin'])
            ->name('admin.users.toggleAdmin');

        Route::post('/users/{user}/toggle-block', [AdminUserController::class, 'toggleBlock'])
            ->name('admin.users.toggleBlock');
    });

/*
|--------------------------------------------------------------------------
| Admin Coupons
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('coupons', AdminCouponController::class)
            ->except(['show']);

        Route::patch('coupons/{coupon}/toggle', [AdminCouponController::class, 'toggleStatus'])
            ->name('coupons.toggle');
    });

/*
|--------------------------------------------------------------------------
| Admin Reminder Emails (Resend)
|--------------------------------------------------------------------------
*/
Route::post('/users/send-reminder', [AdminUserController::class, 'sendReminder'])
    ->name('admin.users.sendReminder');

/*
|--------------------------------------------------------------------------
| Admin Payments & User Details
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Payments
        Route::get('/payments', [AdminPaymentController::class, 'index'])
            ->name('payments.index');

        Route::get('/payments/{payment}/invoice', [AdminPaymentController::class, 'invoice'])
            ->name('payments.invoice');

        Route::post('/payments/{payment}/resend-invoice', [AdminPaymentController::class, 'resendInvoice'])
            ->name('payments.resend-invoice');

        // User Details
        Route::get('/users/{user}/payments', [AdminUserController::class, 'payments'])
            ->name('users.payments');

        Route::get('/users/{user}', [AdminUserController::class, 'show'])
            ->name('users.show');

        // Settings
        Route::get('/settings', [AdminSettingController::class, 'index'])
            ->name('settings.index');

        Route::post('/settings', [AdminSettingController::class, 'update'])
            ->name('settings.update');
    });

/*
|--------------------------------------------------------------------------
| Admin Video Creation
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/videos', [AdminVideoController::class, 'index'])
            ->name('videos.index');

        Route::get('/videos/create', [AdminVideoController::class, 'create'])
            ->name('videos.create');

        Route::post('/videos', [AdminVideoController::class, 'store'])
            ->name('videos.store');

        Route::get('/videos/{video}/edit', [AdminVideoController::class, 'edit'])
            ->name('videos.edit');

        Route::put('/videos/{video}', [AdminVideoController::class, 'update'])
            ->name('videos.update');

        Route::patch('/videos/{video}/toggle', [AdminVideoController::class, 'toggle'])
            ->name('videos.toggle');
    });
