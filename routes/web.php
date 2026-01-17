<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShortUrlController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\CompanyController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Auth::routes(['register' => false]);

// Protected Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Short URLs
    Route::prefix('short-urls')->group(function () {
        Route::get('/', [ShortUrlController::class, 'index'])->name('short-urls.index');
        Route::get('/create', [ShortUrlController::class, 'create'])->name('short-urls.create');
        Route::post('/', [ShortUrlController::class, 'store'])->name('short-urls.store');
        Route::get('/{shortUrl}/edit', [ShortUrlController::class, 'edit'])->name('short-urls.edit');
        Route::put('/{shortUrl}', [ShortUrlController::class, 'update'])->name('short-urls.update');
        Route::delete('/{shortUrl}', [ShortUrlController::class, 'destroy'])->name('short-urls.destroy');
        Route::get('/{shortUrl}/analytics', [ShortUrlController::class, 'analytics'])->name('short-urls.analytics');
    });
    
    // Invitations
    Route::prefix('invitations')->group(function () {
        Route::get('/', [InvitationController::class, 'index'])->name('invitations.index');
        Route::get('/create', [InvitationController::class, 'create'])->name('invitations.create');
        Route::post('/', [InvitationController::class, 'store'])->name('invitations.store');
        Route::delete('/{invitation}', [InvitationController::class, 'destroy'])->name('invitations.destroy');
    });
    
    // Companies (SuperAdmin only)
    Route::middleware(['role:superadmin'])->prefix('companies')->group(function () {
        Route::get('/', [CompanyController::class, 'index'])->name('companies.index');
        Route::get('/create', [CompanyController::class, 'create'])->name('companies.create');
        Route::post('/', [CompanyController::class, 'store'])->name('companies.store');
        Route::get('/{company}', [CompanyController::class, 'show'])->name('companies.show');
        Route::get('/{company}/edit', [CompanyController::class, 'edit'])->name('companies.edit');
        Route::put('/{company}', [CompanyController::class, 'update'])->name('companies.update');
        Route::delete('/{company}', [CompanyController::class, 'destroy'])->name('companies.destroy');
    });
});

// Public invitation routes
Route::get('/invitations/accept/{token}', [InvitationController::class, 'accept'])->name('invitations.accept');
Route::post('/invitations/complete/{token}', [InvitationController::class, 'completeRegistration'])->name('invitations.complete');

// Public URL Redirect (must be last)
Route::get('/{code}', [ShortUrlController::class, 'show'])->name('short-urls.redirect');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
