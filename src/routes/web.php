<?php

use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FieldDefinitionController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('cms')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [SessionController::class, 'create'])->name('login');
        Route::post('/login', [SessionController::class, 'store'])->middleware('throttle:5,1');
    });

    Route::middleware('auth')->group(function (): void {
        Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
        Route::get('/', DashboardController::class)->name('cms.dashboard');
        Route::resource('modules', ModuleController::class)
            ->only(['index', 'create', 'store', 'show', 'edit', 'update'])
            ->names('cms.modules');
        Route::resource('modules.fields', FieldDefinitionController::class)
            ->only(['create', 'store', 'edit', 'update', 'destroy'])
            ->names('cms.modules.fields');
        Route::resource('users', UserController::class)
            ->only(['index', 'create', 'store', 'edit', 'update'])
            ->middleware('can:manage-users')
            ->names('cms.users');
    });
});
