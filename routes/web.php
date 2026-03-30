<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DonorAuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\DonorDashboardController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', function () { return view('about'); })->name('about');
Route::get('/projects', [HomeController::class, 'projects'])->name('projects.list');
Route::get('/project/{id}', [HomeController::class, 'showProject'])->name('project.show');
Route::get('/post/{id}', [HomeController::class, 'showPost'])->name('post.show');
Route::get('/contact', function () { return view('contact'); })->name('contact.show');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// Guest Donation
Route::get('/donate', function () {
    return view('donate');
})->name('donate');
Route::match(['get', 'post'], '/donate/guest', [PaymentController::class, 'guestDonation'])->name('donate.guest');
Route::get('/payment/guest/callback', [PaymentController::class, 'handleGuestCallback'])->name('payment.guest.callback');

// Donor Authentication Routes
Route::prefix('donor')->group(function () {
    Route::get('/register', [DonorAuthController::class, 'showRegisterForm'])->name('donor.register');
    Route::post('/register', [DonorAuthController::class, 'register'])->name('donor.register.submit');
    Route::get('/login', [DonorAuthController::class, 'showLoginForm'])->name('donor.login');
    Route::post('/login', [DonorAuthController::class, 'login'])->name('donor.login.submit');
    Route::get('/check-email', [DonorAuthController::class, 'checkEmail'])->name('donor.check.email');
});

// Donor Protected Routes
Route::middleware(['auth:donor'])->prefix('donor')->group(function () {
    Route::get('/profile', [DonorDashboardController::class, 'profile'])->name('donor.profile');
    Route::post('/profile/update', [DonorDashboardController::class, 'updateProfile'])->name('donor.profile.update');
    Route::get('/donate-now', [DonorDashboardController::class, 'donate'])->name('donor.donate');
    Route::post('/payment/initialize', [PaymentController::class, 'initializePayment'])->name('payment.initialize');
    Route::get('/logout', [DonorAuthController::class, 'logout'])->name('donor.logout');
});

// Payment Callback
Route::get('/payment/callback', [PaymentController::class, 'handleCallback'])->name('payment.callback');
Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');

// Admin Authentication Routes
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
});

// Admin Protected Routes
Route::middleware(['auth:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    
    // Donors Management
    Route::get('/donors', [AdminDashboardController::class, 'donors'])->name('admin.donors');
    Route::post('/donors/{id}/toggle-status', [AdminDashboardController::class, 'toggleDonorStatus'])->name('admin.donors.toggle');
    Route::delete('/donors/{id}', [AdminDashboardController::class, 'deleteDonor'])->name('admin.donors.delete');
    
    // Projects Management
    Route::resource('projects', ProjectController::class)->names([
        'index' => 'admin.projects.index',
        'create' => 'admin.projects.create',
        'store' => 'admin.projects.store',
        'edit' => 'admin.projects.edit',
        'update' => 'admin.projects.update',
        'destroy' => 'admin.projects.destroy',
    ]);
    
    // Posts Management
    Route::resource('posts', PostController::class)->names([
        'index' => 'admin.posts.index',
        'create' => 'admin.posts.create',
        'store' => 'admin.posts.store',
        'edit' => 'admin.posts.edit',
        'update' => 'admin.posts.update',
        'destroy' => 'admin.posts.destroy',
    ]);
    
    // Contacts & Newsletters
    Route::get('/contacts', [ContactController::class, 'index'])->name('admin.contacts');
    Route::get('/newsletters', [NewsletterController::class, 'index'])->name('admin.newsletters');
});
