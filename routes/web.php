<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AlimentoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ConsumoController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\RecomendacionController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('landing'))->name('landing');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('nutriauth')->group(function () {
    Route::middleware('nutriadmin')->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::resource('usuarios', UsuarioController::class);
    });

    Route::middleware('nutriuser')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('categorias', CategoriaController::class);
        Route::resource('alimentos', AlimentoController::class);
        Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil.index');
        Route::post('/perfil', [PerfilController::class, 'store'])->name('perfil.store');
        Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');
        Route::resource('consumo', ConsumoController::class);
        Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
        Route::get('/recomendaciones', [RecomendacionController::class, 'index'])->name('recomendaciones.index');
        Route::get('/about', [AboutController::class, 'index'])->name('about.index');
    });
});
