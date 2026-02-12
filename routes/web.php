<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LeadController as AdminLeadController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ManagementController;
use App\Http\Controllers\PropertiesController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Central Landing Page Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/about', [LandingController::class, 'about'])->name('about');
Route::get('/contact', [LandingController::class, 'contact'])->name('contact');

/*
|--------------------------------------------------------------------------
| Lead Capture Routes
|--------------------------------------------------------------------------
*/

Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');

/*
|--------------------------------------------------------------------------
| Canterra Management Website Routes
|--------------------------------------------------------------------------
*/

Route::prefix('management')->name('management.')->group(function () {
    Route::get('/', [ManagementController::class, 'index'])->name('index');
    Route::get('/about', [ManagementController::class, 'about'])->name('about');
    Route::get('/contact', [ManagementController::class, 'contact'])->name('contact');

    // Services
    Route::get('/services', [ManagementController::class, 'services'])->name('services');
    Route::get('/services/{slug}', [ManagementController::class, 'showService'])->name('services.show');

    // Projects
    Route::get('/projects', [ManagementController::class, 'projects'])->name('projects');
    Route::get('/projects/{slug}', [ManagementController::class, 'showProject'])->name('projects.show');

    // Blog
    Route::get('/blog', [ManagementController::class, 'blogs'])->name('blog');
    Route::get('/blog/{slug}', [ManagementController::class, 'showBlog'])->name('blog.show');
});

/*
|--------------------------------------------------------------------------
| Canterra Properties Website Routes
|--------------------------------------------------------------------------
*/

Route::prefix('properties')->name('properties.')->group(function () {
    Route::get('/', [PropertiesController::class, 'index'])->name('index');
    Route::get('/listings', [PropertiesController::class, 'listings'])->name('listings');
    Route::get('/listing/{slug}', [PropertiesController::class, 'show'])->name('show');

    // Blog
    Route::get('/blog', [PropertiesController::class, 'blogs'])->name('blog');
    Route::get('/blog/{slug}', [PropertiesController::class, 'showBlog'])->name('blog.show');
});

/*
|--------------------------------------------------------------------------
| Admin Dashboard Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Lead Management
    Route::get('/leads', [AdminLeadController::class, 'index'])->name('leads.index');
    Route::get('/leads/export', [AdminLeadController::class, 'export'])->name('leads.export');
    Route::get('/leads/{id}', [AdminLeadController::class, 'show'])->name('leads.show');
    Route::patch('/leads/{id}/status', [AdminLeadController::class, 'updateStatus'])->name('leads.updateStatus');
    Route::post('/leads/{id}/notes', [AdminLeadController::class, 'addNote'])->name('leads.addNote');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes (for Admin)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => inertia('Auth/Login'))->name('login');
    Route::post('/login', [\App\Http\Controllers\Auth\AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [\App\Http\Controllers\Auth\AuthController::class, 'logout'])->name('logout');
});
