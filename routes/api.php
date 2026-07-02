<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;


// ═══════════════════════════════════════════════════
// TEST ROUTE - Verify auth is working
// ═══════════════════════════════════════════════════
Route::get('/auth-test', function() {
    return response()->json([
        'authenticated' => auth()->check(),
        'user' => auth()->user() ? [
            'id'    => auth()->user()->id,
            'name'  => auth()->user()->name,
            'email' => auth()->user()->email,
            'role'  => auth()->user()->role,
        ] : null,
        'session_id' => session()->getId(),
    ]);
})->middleware('auth');


// ═══════════════════════════════════════════════════
// AUTHENTICATED ROUTES
// ═══════════════════════════════════════════════════
Route::middleware('auth')->group(function () {
    
    // ─── Staff / Team Members ───────────────────
    Route::get('/staff', [StaffController::class, 'index']);
    Route::post('/staff', [StaffController::class, 'store']);
    Route::put('/staff/{user}', [StaffController::class, 'update']);
    Route::delete('/staff/{user}', [StaffController::class, 'destroy']);
    
    // ─── Products ───────────────────────────────
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{product}', [ProductController::class, 'update']);
    Route::patch('/products/{product}/stock', [ProductController::class, 'updateStock']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);
    Route::delete('/products/{product}/image', [ProductController::class, 'deleteImage']);
    Route::get('/products/{product}/related', [ProductController::class, 'related']);
    
    // ─── Sales ──────────────────────────────────
    Route::get('/sales', [SaleController::class, 'index']);
    Route::get('/sales/stats', [SaleController::class, 'stats']);
    Route::post('/sales', [SaleController::class, 'store']);
    Route::delete('/sales/{sale}', [SaleController::class, 'destroy']);
    
    // ─── Subscribers ────────────────────────────
    Route::get('/subscribers', [SubscriberController::class, 'index']);
    Route::delete('/subscribers/{subscriber}', [SubscriberController::class, 'destroy']);
    Route::get('/subscribers/export', [SubscriberController::class, 'export']);
});

// Dashboard
Route::get('/dashboard/stats', [DashboardController::class, 'stats']);

// Products
Route::get('/products', [ProductController::class, 'index']);
Route::post('/products', [ProductController::class, 'store']);
Route::put('/products/{product}', [ProductController::class, 'update']);
Route::delete('/products/{product}', [ProductController::class, 'destroy']);
Route::patch('/products/{product}/stock', [ProductController::class, 'updateStock']);
Route::delete('/products/{product}/image', [ProductController::class, 'deleteImage']);
Route::get('/products/{product}', [ProductController::class, 'show']);
Route::get('/products/{product}/related', [ProductController::class, 'related']);

// Sales
Route::get('/sales', [SaleController::class, 'index']);
Route::post('/sales', [SaleController::class, 'store']);
Route::delete('/sales/{sale}', [SaleController::class, 'destroy']);
Route::get('/sales/stats', [SaleController::class, 'stats']);

// Staff
Route::middleware(['auth'])->group(function () {
    Route::get('/staff', [StaffController::class, 'index']);
    Route::post('/staff', [StaffController::class, 'store']);
    Route::put('/staff/{user}', [StaffController::class, 'update']);  // ✅ {user} auto-resolves
    Route::delete('/staff/{user}', [StaffController::class, 'destroy']);
});
// Subscribers
Route::get('/subscribers', [SubscriberController::class, 'index']);
Route::post('/subscribers', [SubscriberController::class, 'store']);
Route::delete('/subscribers/{subscriber}', [SubscriberController::class, 'destroy']);
Route::get('/subscribers/export', [SubscriberController::class, 'export']);
Route::post('/subscribers/check-email', [SubscriberController::class, 'checkEmail']);

// Events (Public)
Route::get('/events', [EventController::class, 'index']);
Route::get('/events/featured', [EventController::class, 'featured']);
Route::get('/events/{id}', [EventController::class, 'show']);
Route::post('/events/{id}/participate', [EventController::class, 'incrementParticipants']);

// Events (Admin Only)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/events', [EventController::class, 'store']);
    Route::put('/events/{id}', [EventController::class, 'update']);
    Route::delete('/events/{id}', [EventController::class, 'destroy']);
});


Route::get('/api/hero-images', function () {
    $directory = public_path('images/gallery/');
    
    if (!File::isDirectory($directory)) {
        return response()->json(['images' => []]);
    }
    
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
    
    $files = collect(File::files($directory))
        ->filter(function ($file) use ($allowedExtensions) {
            return in_array(
                strtolower($file->getExtension()),
                $allowedExtensions
            );
        })
        ->map(function ($file) {
            return [
                'src'  => asset('images/gallery/' . $file->getFilename()),
                'name' => pathinfo($file->getFilename(), PATHINFO_FILENAME),
                'size' => $file->getSize(),
                'modified' => $file->getMTime(),
            ];
        })
        ->sortBy('modified')
        ->values()
        ->toArray();
    
    return response()->json([
        'images' => $files,
        'total'  => count($files),
        'timestamp' => now()->toISOString(),
    ]);
})->name('api.hero-images');

