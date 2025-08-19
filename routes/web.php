<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\UserController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Ruta raíz redirige según el rol o al login
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(
            auth()->user()->rol === 'admin' ? 'admin.libros.index' : 'libros.index'
        );
    }
    return redirect()->route('login');
});

// Autenticación
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.perform');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas accesibles solo para usuarios autenticados
Route::middleware(['auth'])->group(function () {

    // Vista general de libros
    Route::get('/libros', [LibroController::class, 'index'])->name('libros.index');

    // Libros que me gustan
    Route::get('/libros/megusta', [LibroController::class, 'meGusta'])->name('libros.megusta');


    // Buscar libros
    Route::get('/buscar', [LibroController::class, 'buscar'])->name('libros.buscar');

    // Likes (solo uno por usuario se debe controlar en el controlador)
    Route::post('/libros/{libro}/like', [LibroController::class, 'like'])->name('libros.like');
Route::delete('/libros/{libro}/dislike', [LibroController::class, 'dislike'])->name('libros.dislike');

    // Comentarios
    Route::post('/libros/{libro}/comentarios', [ComentarioController::class, 'store'])->name('comentarios.store');

    // Rutas exclusivas para administradores
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        
        // Gestión de libros
        Route::get('/libros', [AdminController::class, 'librosIndex'])->name('libros.index');
        Route::get('/libros/create', [AdminController::class, 'createLibro'])->name('libros.create');
        Route::post('/libros', [AdminController::class, 'storeLibros'])->name('libros.store');
        Route::get('/libros/{libro}/edit', [AdminController::class, 'editLibro'])->name('libros.edit');
        Route::put('/libros/{libro}', [AdminController::class, 'updateLibro'])->name('libros.update');
        Route::delete('/libros/{libro}', [AdminController::class, 'destroyLibro'])->name('libros.destroy');

        // Gestión de usuarios
        Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
        Route::get('/usuarios/{user}/edit', [UserController::class, 'edit'])->name('usuarios.edit');
        Route::put('/usuarios/{user}', [UserController::class, 'update'])->name('usuarios.update');

            Route::put('/usuarios/{user}/rol', [UserController::class, 'updateRol'])->name('usuarios.updateRol');

    });
});