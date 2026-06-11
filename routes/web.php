<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});
// Role Management CRUD routes - require auth
Route::resource('roles', RoleController::class)->middleware('auth');

require __DIR__ . '/settings.php';
