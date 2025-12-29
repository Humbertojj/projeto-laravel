<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\FormularioController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/inicio', function () {
    return 'Bem vindo ao meu primeiro projeto Laravel';
});

Route::get('/home', [HomeController::class, 'index']);

Route::get('/cliente/{id}', [ClienteController::class, 'mostrar'])->whereNumber('id');

Route::get('/cliente/{id}', [ClienteController::class, 'mostrar'] )->name('cliente.mostrar');

Route::get('/produto/{id}', [ProdutoController::class, 'mostrar']) ->name('produto.mostrar');

Route::get('/formulario', [FormularioController::class, 'form']);

Route::post('/formulario', [FormularioController::class, 'enviar'])->name('formulario.enviar');