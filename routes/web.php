<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\AffiliateAccountController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContentPerformanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik (Company Profile)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/affiliate-accounts', [AffiliateAccountController::class, 'index'])->name('affiliate-accounts.index');
Route::get('/affiliate-accounts/{affiliateAccount}', [AffiliateAccountController::class, 'show'])->name('affiliate-accounts.show');

Route::get('/team', [TeamController::class, 'index'])->name('team.index');
Route::get('/team/{employee}', [TeamController::class, 'show'])->name('team.show');

Route::get('/layanan', [ServiceController::class, 'index'])->name('services.index');
Route::get('/layanan/{service:slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/galeri', [GalleryController::class, 'index'])->name('galleries.index');

Route::get('/about', [AboutController::class, 'index'])->name('about.index');

Route::get('/content-performances', [ContentPerformanceController::class, 'index'])->name('content-performances.index');

/*
|--------------------------------------------------------------------------
| Autentikasi Manual (Session + Hash)
|--------------------------------------------------------------------------
*/

Route::middleware('admin.guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('admin.auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Halaman Admin (dilindungi middleware admin.auth)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware('admin.auth')
    ->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // CRUD
        Route::resource('articles', Admin\ArticleController::class)->except('show');
        Route::resource('services', Admin\ServiceController::class)->except('show');
        Route::resource('galleries', Admin\GalleryController::class)->except('show');
        Route::resource('affiliate-accounts', Admin\AffiliateAccountController::class)->except('show');
        Route::resource('employees', Admin\EmployeeController::class)->except('show');

        // Profil Perusahaan (data tunggal)
        Route::get('/company-profile', [Admin\CompanyProfileController::class, 'show'])->name('company-profile.show');
        Route::get('/company-profile/create', [Admin\CompanyProfileController::class, 'create'])->name('company-profile.create');
        Route::post('/company-profile', [Admin\CompanyProfileController::class, 'store'])->name('company-profile.store');
        Route::get('/company-profile/edit', [Admin\CompanyProfileController::class, 'edit'])->name('company-profile.edit');
        Route::put('/company-profile', [Admin\CompanyProfileController::class, 'update'])->name('company-profile.update');
        Route::delete('/company-profile', [Admin\CompanyProfileController::class, 'destroy'])->name('company-profile.destroy');

        // Report PDF
        Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/{type}', [Admin\ReportController::class, 'generate'])->name('reports.generate');

        // Akun admin
        Route::get('/account', [Admin\AccountController::class, 'edit'])->name('account.edit');
        Route::put('/account', [Admin\AccountController::class, 'update'])->name('account.update');
    });
