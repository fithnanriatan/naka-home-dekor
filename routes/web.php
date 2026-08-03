<?php

use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\CustomerPasswordController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ProjectPaymentController;
use App\Http\Controllers\Admin\ProjectProgressController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\ProfileController;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PortfolioApiController;
use App\Http\Controllers\Frontend\ServiceFrontendController;

/*
|--------------------------------------------------------------------------
| Landing page & Detail Layanan (publik)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/layanan/{service}', [ServiceFrontendController::class, 'show'])
    ->name('services.show');

/*
|--------------------------------------------------------------------------
| API publik untuk landing page (dikonsumsi oleh assets/js/modules/portfolio.js)
|--------------------------------------------------------------------------
*/
Route::get('/api/portfolio', [PortfolioApiController::class, 'index'])
    ->name('api.portfolio.index');

require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Area Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard', [
                'totalProjects' => Project::count(),
                'inProgressProjects' => Project::where('status', Project::STATUS_IN_PROGRESS)->count(),
                'completedProjects' => Project::where('status', Project::STATUS_COMPLETED)->count(),
                'totalCustomers' => User::where('role', User::ROLE_CUSTOMER)->count(),
                'recentProjects' => Project::with('customer')->latest()->take(5)->get(),
            ]);
        })->name('dashboard');

        Route::resource('projects', ProjectController::class)->only(['index', 'create', 'store', 'show']);

        Route::get('/projects/{project}/progress', [ProjectProgressController::class, 'create'])
            ->name('projects.progress.create');
        Route::post('/projects/{project}/progress', [ProjectProgressController::class, 'store'])
            ->name('projects.progress.store');

        Route::post('/projects/{project}/payments', [ProjectPaymentController::class, 'store'])
            ->name('projects.payments.store');
        Route::resource('customers', CustomerController::class)->only(['index', 'create', 'store', 'show']);

        Route::post('/customers/{customer}/reset-password', [CustomerPasswordController::class, 'store'])
            ->name('customers.password.store');

        Route::resource('portfolios', PortfolioController::class)->except(['show']);
        Route::resource('services', ServiceController::class)->except(['show']);
        Route::resource('reviews', ReviewController::class)->only(['index', 'update', 'destroy']);

        // Modul berikutnya akan ditambahkan di sini:
        // Route::resource('customers', CustomerController::class);
        // Route::resource('portfolios', PortfolioController::class);
        // Route::resource('services', ServiceController::class);
    });

/*
|--------------------------------------------------------------------------
| Area Customer
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('customer.dashboard');
        })->name('dashboard');

        // Modul berikutnya akan ditambahkan di sini:
        // Route::get('/projects/{project}', [CustomerProjectController::class, 'show'])->name('projects.show');
        // Route::post('/projects/{project}/reviews', [CustomerReviewController::class, 'store'])->name('reviews.store');
    });

/*
|--------------------------------------------------------------------------
| Profil (semua role yang login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
