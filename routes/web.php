<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\WatchlistController;
use App\Http\Controllers\CurrencyWebController;
use App\Http\Controllers\SimulationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\PortController as AdminPortController;
use App\Http\Controllers\ArticleController;

// ─── Auth Routes (Guest only) ──────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login',   [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register',[RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Main App Routes (Login required) ──────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        $countries = \App\Models\Country::orderBy('name')->get();
        return view('dashboard', compact('countries'));
    })->name('dashboard');

    Route::get('/compare', function () {
        $countries = \App\Models\Country::orderBy('name')->get();
        return view('compare', compact('countries'));
    });

    Route::get('/ports',     fn() => view('ports'));
    
    Route::get('/simulation', [SimulationController::class, 'index'])->name('simulation.index');
    Route::get('/currency-compare', [CurrencyWebController::class, 'index'])->name('currency.compare');
    
    Route::resource('watchlist', WatchlistController::class)->except(['create', 'show', 'edit']);

    Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('/articles/{slug}', [ArticleController::class, 'show'])->name('articles.show');

    // ─── Admin Routes (Admin only) ──────────────────────────────────────────
    Route::middleware(\App\Http\Middleware\AdminMiddleware::class)->prefix('admin')->name('admin.')->group(function () {

        Route::get('/', fn() => redirect()->route('admin.users.index'));

        // User Management CRUD
        Route::get('/users',              [UserController::class, 'index'])->name('users.index');
        Route::post('/users',             [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit',  [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}',       [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}',    [UserController::class, 'destroy'])->name('users.destroy');
        Route::post('/users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');

        // Admin Resource Routes
        Route::resource('articles', AdminArticleController::class)->except(['show']);
        Route::resource('ports', AdminPortController::class)->except(['show']);

        // Legacy admin page (kata-kata sentimen)
        Route::get('/settings', fn() => view('admin'))->name('settings');
    });
});
