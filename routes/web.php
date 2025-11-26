<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MUsuarioController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/usuarios', [MUsuarioController::class, 'indexView'])->name('usuarios.index');
Route::get('/usuarios/crear', [MUsuarioController::class, 'createView'])->name('usuarios.create');
Route::post('/usuarios', [MUsuarioController::class, 'store'])->name('usuarios.store');
Route::delete('/usuarios/{id}', [MUsuarioController::class, 'destroy'])->name('usuarios.destroy');
Route::put('/usuarios/{id}', [MUsuarioController::class, 'update'])
    ->name('usuarios.update');
Route::get('/usuarios/{id}/editar', [MUsuarioController::class, 'editView'])
    ->name('usuarios.edit');
