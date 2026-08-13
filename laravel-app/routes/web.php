<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\JobController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Alumni Routes
Route::prefix('alumni')->group(function () {
    Route::get('/', [AlumniController::class, 'index'])->name('alumni.index');
    Route::get('/create', [AlumniController::class, 'create'])->name('alumni.create');
    Route::post('/', [AlumniController::class, 'store'])->name('alumni.store');
    Route::get('/{alumni}', [AlumniController::class, 'show'])->name('alumni.show');
    Route::get('/{alumni}/edit', [AlumniController::class, 'edit'])->name('alumni.edit');
    Route::put('/{alumni}', [AlumniController::class, 'update'])->name('alumni.update');
    Route::delete('/{alumni}', [AlumniController::class, 'destroy'])->name('alumni.destroy');
    Route::get('/search', [AlumniController::class, 'search'])->name('alumni.search');
    Route::get('/analytics/dashboard', [AlumniController::class, 'analytics'])->name('alumni.analytics');
});

// Event Routes
Route::prefix('events')->group(function () {
    Route::get('/', [EventController::class, 'index'])->name('events.index');
    Route::get('/upcoming', [EventController::class, 'upcoming'])->name('events.upcoming');
    Route::get('/past', [EventController::class, 'past'])->name('events.past');
    Route::get('/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/', [EventController::class, 'store'])->name('events.store');
    Route::get('/{event}', [EventController::class, 'show'])->name('events.show');
    Route::get('/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/{event}', [EventController::class, 'destroy'])->name('events.destroy');
    Route::post('/{event}/register', [EventController::class, 'register'])->name('events.register');
});

// News Routes
Route::prefix('news')->group(function () {
    Route::get('/', [NewsController::class, 'index'])->name('news.index');
    Route::get('/recent', [NewsController::class, 'recent'])->name('news.recent');
    Route::get('/category/{category}', [NewsController::class, 'byCategory'])->name('news.category');
    Route::get('/create', [NewsController::class, 'create'])->name('news.create');
    Route::post('/', [NewsController::class, 'store'])->name('news.store');
    Route::get('/{news}', [NewsController::class, 'show'])->name('news.show');
    Route::get('/{news}/edit', [NewsController::class, 'edit'])->name('news.edit');
    Route::put('/{news}', [NewsController::class, 'update'])->name('news.update');
    Route::delete('/{news}', [NewsController::class, 'destroy'])->name('news.destroy');
});

// Job Routes
Route::prefix('jobs')->group(function () {
    Route::get('/', [JobController::class, 'index'])->name('jobs.index');
    Route::get('/recent', [JobController::class, 'recent'])->name('jobs.recent');
    Route::get('/company/{company}', [JobController::class, 'byCompany'])->name('jobs.company');
    Route::get('/type/{type}', [JobController::class, 'byType'])->name('jobs.type');
    Route::get('/create', [JobController::class, 'create'])->name('jobs.create');
    Route::post('/', [JobController::class, 'store'])->name('jobs.store');
    Route::get('/{job}', [JobController::class, 'show'])->name('jobs.show');
    Route::get('/{job}/edit', [JobController::class, 'edit'])->name('jobs.edit');
    Route::put('/{job}', [JobController::class, 'update'])->name('jobs.update');
    Route::delete('/{job}', [JobController::class, 'destroy'])->name('jobs.destroy');
});

// API Routes for AJAX
Route::prefix('api')->group(function () {
    Route::post('/events/{event}/register', [EventController::class, 'register'])->name('api.events.register');
});
