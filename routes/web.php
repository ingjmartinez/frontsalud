<?php

use App\Http\Controllers\Admin\ComponentCatalogController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::post('/contacto', [ContactController::class, 'store'])->name('contacto.enviar');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/admin', fn () => Inertia::render('Admin/Dashboard'))->name('admin.dashboard');
    Route::get('/admin/modulos/{module}', [ModuleController::class, 'show'])
        ->where('module', '[a-z-]+')
        ->name('admin.modules.show');
    Route::get('/admin/componentes', [ComponentCatalogController::class, 'index'])->name('admin.components.index');
    Route::get('/admin/componentes/{category}/{page}', [ComponentCatalogController::class, 'show'])
        ->where('category', '[a-z-]+')
        ->where('page', '[a-z0-9-]+(?:/[a-z0-9-]+)*')
        ->name('admin.components.show');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
