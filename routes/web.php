<?php

use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\ProjectController as CustomerProjectController;
use App\Http\Controllers\Customer\ReviewController as CustomerReviewController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\CustomerPasswordController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ProjectPaymentController;
use App\Http\Controllers\Admin\ProjectProgressController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PortfolioApiController;
use App\Http\Controllers\Frontend\ServiceFrontendController;
use App\Http\Controllers\ProfileController;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Route;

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

        Route::resource('projects', ProjectController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update']);
        Route::get('/projects/{project}/invoice', [ProjectController::class, 'invoice'])
            ->name('projects.invoice');
        Route::patch('/projects/{project}/complete', [ProjectController::class, 'markAsCompleted'])
            ->name('projects.complete');
        Route::patch('/projects/{project}/cancel', [ProjectController::class, 'markAsCancelled'])
            ->name('projects.cancel');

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
        Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/projects/{project}', [CustomerProjectController::class, 'show'])->name('projects.show');
        Route::get('/projects/{project}/invoice', [CustomerProjectController::class, 'invoice'])->name('projects.invoice');
        Route::post('/projects/{project}/reviews', [CustomerReviewController::class, 'store'])->name('reviews.store');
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
