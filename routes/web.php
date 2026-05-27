<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

Route::get('/', fn() => redirect('/login'));

Route::get('/login',   [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',  [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('admin')->group(function () {
    Route::get('/admin/usuarios',                [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/usuarios/crear',          [AdminController::class, 'create'])->name('admin.create');
    Route::post('/admin/usuarios',               [AdminController::class, 'store'])->name('admin.store');
    Route::get('/admin/usuarios/{id}/editar',    [AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/admin/usuarios/{id}',           [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/admin/usuarios/{id}',        [AdminController::class, 'destroy'])->name('admin.destroy');
});

Route::middleware('user')->group(function () {
    Route::get('/perfil', [ProfileController::class, 'index'])->name('perfil');
});
