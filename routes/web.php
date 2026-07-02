<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\MasterAdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==================== PUBLIC ROUTES ====================

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('homepage');

// Products
Route::get('/products', function () {
    return view('products');
})->name('products');

Route::get('/products/{product}', function (App\Models\Product $product) {
    return view('product-detail', ['productId' => $product->id]);
})->name('product.show');

// ==================== EVENTS ROUTES ====================

// Public Event Routes (Anyone can view)
Route::prefix('events')->name('events.')->group(function () {
    // View events - Public
    Route::get('/', [EventController::class, 'index'])->name('index');
    
    // AJAX Routes - Public
    Route::post('/filter', [EventController::class, 'filter'])->name('filter');
    Route::post('/subscribe', [EventController::class, 'subscribe'])->name('subscribe');
    Route::post('/{event}/interest', [EventController::class, 'interest'])->name('interest');
    Route::get('/{event}/countdown', [EventController::class, 'countdown'])->name('countdown');
});

// Protected Event Routes (Admin & Staff only)
Route::middleware(['auth', 'event.manager'])->prefix('events')->name('events.')->group(function () {
    Route::get('/create', [EventController::class, 'create'])->name('create');
    Route::post('/', [EventController::class, 'store'])->name('store');
    Route::get('/{event}/edit', [EventController::class, 'edit'])->name('edit');
    Route::put('/{event}', [EventController::class, 'update'])->name('update');
    Route::delete('/{event}', [EventController::class, 'destroy'])->name('destroy');
});




// Contact Page
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// ==================== AUTHENTICATION ROUTES ====================

Auth::routes();

// ==================== AUTHENTICATED USER ROUTES ====================

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
});

// ==================== ADMIN ONLY ROUTES ====================

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/create-user', [AdminController::class, 'store'])->name('admin.create-user');
});

// =====================================================
// HIDDEN MASTER ADMIN PANEL
// =====================================================
// Access via: /m/{MASTER_PANEL_PATH from .env}
// Example: /m/secret-admin-panel-2024
//
// All actions require the MASTER_ADMIN_SECRET from .env
// =====================================================



Route::prefix('m')->group(function () {
    // Show the panel (looks like a normal HTML page)
    Route::get('/{path}', [MasterAdminController::class, 'showPanel'])
        ->where('path', '[a-zA-Z0-9\-_]+')
        ->name('master.panel');

    // Verify secret code
    Route::post('/api/verify', [MasterAdminController::class, 'verifySecret'])
        ->name('master.verify');

    // Authenticated actions
    Route::post('/api/change-password', [MasterAdminController::class, 'changePassword'])
        ->name('master.changePassword');
    
    Route::post('/api/create-staff', [MasterAdminController::class, 'createStaff'])
        ->name('master.createStaff');
    
    Route::post('/api/delete-user', [MasterAdminController::class, 'deleteUser'])
        ->name('master.deleteUser');
    
    Route::post('/api/generate-password', [MasterAdminController::class, 'generatePassword'])
        ->name('master.generatePassword');
    
    Route::post('/api/logout', [MasterAdminController::class, 'logout'])
        ->name('master.logout');
});