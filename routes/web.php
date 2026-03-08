<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\ShippingDetailsController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\UsertrackingCcontroller;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==================== PUBLIC ROUTES ====================

// Homepage
Route::get('/', function () {
    return view('welcome');
});

// Authentication (Laravel default)
Auth::routes();

// Default home route
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Static / Public Pages
Route::controller(UserController::class)->group(function () {
    Route::get('/Aboutus', 'About_us')->name('about.us');
    Route::get('/OurServices', 'Our_services')->name('Our.services');
    Route::get('/News', 'News_us')->name('News.us');
    Route::get('/ContactUs', 'contact_us')->name('contact.us');
    Route::get('/Track', 'track')->name('track.code');
});

// User Signup
Route::get('/auth/signup', [UserController::class, 'signup'])->name('signup');
Route::post('/auth/create', [UserController::class, 'create_user'])->name('user.signup');

// Password Reset via OTP (custom names to avoid conflicts)
Route::controller(ForgotPasswordController::class)->group(function () {
    Route::get('password/forgot', 'showOtpRequestForm')->name('password.otp.request');
    Route::post('password/forgot', 'sendOtp')->name('password.otp.email');
    Route::get('password/otp', 'showOtpVerifyForm')->name('password.otp.form');
    Route::post('password/otp', 'verifyOtpAndReset')->name('password.otp.verify');
});

// OTP Verification (email or phone)
Route::controller(UserController::class)->group(function () {
    Route::get('/verify-otp/{token}', 'showVerifyOtpForm')->name('verify.otp');
    Route::post('/verify-otp', 'submitOtp')->name('verify.otp.submit');
    Route::post('/resend-otp', 'resendOtp')->name('resend.otp');
});

// Public Tracking Page
Route::get('/track/{trackingCode}', [UsertrackingCcontroller::class, 'track'])->name('tracking');

// ==================== ADMIN ROUTES ====================
Route::prefix('admin')->middleware(['auth', 'isAdmin'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'admin_dashboard'])->name('admin.dashboard');

    // Users Management
    Route::controller(ShippingDetailsController::class)->group(function () {
        Route::get('/user/create', 'create')->name('user.create');
        Route::post('/users/store', 'store')->name('admin.users.store');
        Route::get('/users', 'users')->name('users.list');
        Route::get('/hiddenusers', 'hiddenusers')->name('users.listhidden');
        Route::delete('/shipping-details/{id}', 'destroy')->name('shippingDetails.destroy');
    });

    // Tracking Management
    Route::controller(TrackingController::class)->group(function () {
        Route::get('/trackingList', 'index')->name('trackings.index');
        Route::get('/tracking/create', 'create')->name('trackings.create');
        Route::post('/tracking/store', 'store')->name('trackings.store');
        Route::get('/tracking/{id}/edit-location', 'editLocation')->name('trackings.editLocation');
        Route::post('/tracking/{id}/update-location', 'updateLocation')->name('trackings.updateLocation');
        Route::get('/tracking/show-location', 'showLocation')->name('trackings.showLocation');
    });
    Route::get('/admin/trackings/{id}/message',
    [TrackingController::class,'sendMessageForm']
)->name('trackings.sendMessageForm');

Route::post('/admin/trackings/{id}/message',
    [TrackingController::class,'sendMessage']
)->name('trackings.sendMessage');
});
