<?php

use App\Http\Controllers\ModalController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;

Route::inertia('/', 'Welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::get('modal', [ModalController::class, 'index'])->name('modal');
    Route::get('modal/{modal}', [ModalController::class, 'show'])->name('modal.show');
    Route::resource('posts', PostController::class);
    Route::get('permissions', [PermissionController::class, 'index'])->middleware(['permission:view-all-permissions'])->name('permissions.index');
    Route::put('permissions/{user}', [PermissionController::class, 'update'])->middleware(['permission:edit-all-permissions'])->name('permissions.update');
});

require __DIR__.'/settings.php';
