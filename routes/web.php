<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MotoController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\ModeloController;
use App\Http\Controllers\PreventaController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\CompraController;



use Illuminate\Support\Facades\Route;

Route::get('/admin', function () {
    return view('admin');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//Los usuarios deben estar logueados para poder acceder a las siguientes rutas
Route::resource('moto', MotoController::class)->middleware(['auth', 'verified']);
Route::resource('marca', MarcaController::class)->middleware(['auth', 'verified']);
Route::resource('modelo', ModeloController::class)->middleware(['auth', 'verified']);

//Para que se carguen los modelos tras seleccionar la marca
Route::get('/get-modelos/{marcaId}', [MotoController::class, 'getModelosPorMarca']);


Route::get('/', function () {return view('home');});
Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo');
Route::post('/venta', [VentaController::class, 'store'])->name('venta.store');
Route::post('/compra', [CompraController::class, 'store'])->name('compra.store');
Route::resource('ventas', CompraController::class);


Route::get('/preventa/{id_moto}', [PreventaController::class, 'show'])->name('preventa');
Route::get('/venta/{id_moto}', [VentaController::class, 'show'])->name('venta');
Route::resource('compras', CompraController::class);



require __DIR__.'/auth.php';