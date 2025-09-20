<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdministracionController;

use Illuminate\Support\Facades\Route;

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

    // CLIENTES
    Route::get('/clientes', [AdministracionController::class, 'clientes'])
        ->middleware(['auth', 'verified'])
        ->name('clientes');   
        // Crear Cliente
        Route::post('/crearClientes', [AdministracionController::class, 'crearClientes'])
        ->middleware(['auth', 'verified'])
        ->name('crearClientes'); 
    // Actiaulizar y Eliminar Clientes(soft-delete)
    Route::put('/clientes/{id}/{tipo}', [AdministracionController::class, 'updateClientes'])
    ->whereIn('tipo',['cliente','grupo'])
    ->middleware(['auth', 'verified'])
    ->name('clientes.update');
    // Pagina editar Grupos de clientes
    Route::get('/clientes/{id}/edit', [AdministracionController::class, 'editarClientes'])
        ->middleware(['auth', 'verified'])
        ->name('clientes.edit');
    // CREAR ETIQUETAS, GRUPOS Y MOSTRAR ETIQUETAS E INTEGRANTES SELECCIONADOS PARA LOS GRUPOS
    Route::post('/clientes', [AdministracionController::class, 'createClientes'])
        ->middleware(['auth', 'verified'])
        ->name('clientes.create');

require __DIR__.'/auth.php';
