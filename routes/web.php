<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PedidoController;

Route::post('/pedido/agregar/{id}', [PedidoController::class, 'agregar'])->name('pedido.agregar');


Route::post('pedido/agregar/{id}', [PedidoController::class, 'agregar'])->name('pedido.agregar');


Route::middleware(['auth'])->group(function () {
    Route::resource('menus', MenuController::class);
});


Route::post('/pedido/agregar/{id}', [PedidoController::class, 'agregar'])->name('pedido.agregar');

Route::get('/menu', [MenuController::class, 'index'])->name('menu');

// Para agregar pedidos (la crearemos luego)
Route::post('/pedido/agregar/{id}', [PedidoController::class, 'agregar'])->name('pedido.agregar');


Route::get('/', [ProductoController::class, 'index'])->name('menu');
Route::post('/pedir/{id}', [PedidoController::class, 'store'])->middleware('auth');


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
