<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\ShippingDetailsController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\UsertrackingCcontroller;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them
| will be assigned to the "web" middleware group.
|
*/

Route::get('/', function () {
    return view('welcome');
});
Auth::routes();
// Home
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Static pages
Route::get('/Aboutus', [UserController::class, 'About_us'])->name('about.us');
Route::get('/OurServices', [UserController::class, 'Our_services'])->name('Our.services');
Route::get('/News', [UserController::class, 'News_us'])->name('News.us');
Route::get('/ContactUs', [UserController::class, 'contact_us'])->name('contact.us');
Route::get('/Track', [UserController::class, 'track'])->name('track.code');



// Route::get('/auth/login', [LoginController::class, 'showLoginForm'])->name('login');
// Route::post('/auth/login', [LoginController::class, 'login'])->name('login.submit');

// Auth / Signup
Route::get('/auth/signup', [UserController::class, 'signup'])->name('signup');
Route::post('/auth/create', [UserController::class, 'create_user'])->name('user.signup');

// Forgot Password with OTP
Route::get('password/forgot', [ForgotPasswordController::class, 'showOtpRequestForm'])->name('password.request');
Route::post('password/forgot', [ForgotPasswordController::class, 'sendOtp'])->name('password.email');

// OTP Verify + Reset Form
Route::get('password/otp', [ForgotPasswordController::class, 'showOtpVerifyForm'])->name('password.otp.form');
Route::post('password/otp', [ForgotPasswordController::class, 'verifyOtpAndReset'])->name('password.otp.verify');

// OTP verification page
Route::get('/verify-otp/{token}', [UserController::class, 'showVerifyOtpForm'])->name('verify.otp');

// OTP submission
Route::post('/verify-otp', [UserController::class, 'submitOtp'])->name('verify.otp.submit');

// Optional: Resend OTP
Route::post('/resend-otp', [UserController::class, 'resendOtp'])->name('resend.otp');

// Track view (public)
Route::get('/track/{trackingCode}', [UsertrackingCcontroller::class, 'track'])->name('tracking');


// ====================== ADMIN ROUTES ======================
Route::prefix('admin')->middleware(['auth', 'isAdmin'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'admin_dashboard'])->name('admin.dashboard');

    // Users
    Route::get('/user/create', [ShippingDetailsController::class, 'create'])->name('user.create');
    Route::post('/users/store', [ShippingDetailsController::class, 'store'])->name('admin.users.store');
    Route::get('/users', [ShippingDetailsController::class, 'users'])->name('users.list');
    Route::get('/hiddenusers', [ShippingDetailsController::class, 'hiddenusers'])->name('users.listhidden');
    Route::delete('/shipping-details/{id}', [ShippingDetailsController::class, 'destroy'])->name('shippingDetails.destroy');

    // Tracking
    Route::get('/trackingList', [TrackingController::class, 'index'])->name('trackings.index'); 
    Route::get('/tracking/create', [TrackingController::class, 'create'])->name('trackings.create'); 
    Route::post('/tracking/store', [TrackingController::class, 'store'])->name('trackings.store');
    Route::get('/tracking/{id}/edit-location', [TrackingController::class, 'editLocation'])->name('trackings.editLocation');
    Route::post('/tracking/{id}/update-location', [TrackingController::class, 'updateLocation'])->name('trackings.updateLocation');
    Route::get('/tracking/show-location', [TrackingController::class, 'showLocation'])->name('trackings.showLocation');
});
