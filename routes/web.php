<?php

use App\Http\Controllers\ModalController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\KeycloakController;

Route::inertia('/', 'Welcome')->name('home');

Route::get('/register', [KeycloakController::class, 'create'])->name('register');
Route::get('/auth/keycloak', [KeycloakController::class, 'redirect'])->name('keycloak.redirect');
Route::get('/auth/keycloak/callback', [KeycloakController::class, 'callback'])->name('keycloak.callback');
Route::post('/auth/keycloak/register', [KeycloakController::class, 'store'])->name('keycloak.store');
Route::get('/logout-kc', [KeycloakController::class, 'logoutKc'])->middleware('web')->name('logout');
Route::get('/login', function () {
    return redirect('/auth/keycloak');
})->name('login');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::get('modal', [ModalController::class, 'index'])->name('modal');
    Route::get('modal/{modal}', [ModalController::class, 'show'])->name('modal.show');
    Route::resource('posts', PostController::class);
    Route::get('permissions', [PermissionController::class, 'index'])->middleware(['permission:view-all-permissions'])->name('permissions.index');
    Route::put('permissions/{user}', [PermissionController::class, 'update'])->middleware(['permission:edit-all-permissions'])->name('permissions.update');
});

require __DIR__.'/settings.php';
