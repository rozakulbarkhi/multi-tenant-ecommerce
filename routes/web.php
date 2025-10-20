<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\TenantController;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Tenant management routes (Central app)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('tenants', TenantController::class);
    Route::patch('tenants/{tenant}/toggle-status', [TenantController::class, 'toggleStatus'])
        ->name('tenants.toggle-status');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
