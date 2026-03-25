<?php

use App\Http\Controllers\BrahmaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\LocalizadorUnitController;
use App\Http\Controllers\JoaoController;
use App\Http\Controllers\AldoMouraController;
use App\Http\Controllers\SomaController;
use App\Http\Controllers\TestTestPascalCaseController;
use App\Http\Controllers\LivroController;     

Route::get('/pedro', function () {
    dd('PEDRO');
});

Route::get('/user/{id}', function (string $id) {
    return 'User ID: '  . $id;
});

Route::get('/user/{id}/{nome}', function (string $id, string $nome) {
    return 'User ID: '  . $id . "<br>" . 'User Name: ' . $nome;
});


Route::get('/samuel', function () {
    dd('SAMUEL');
});

Route::get('/user', [UsuarioController::class, 'index']);

Route::get('/coca-cola', [ProdutoController::class, 'cocaCola']);

Route::get('unit', [LocalizadorUnitController::class, 'unit']);

Route::get('brahma', [BrahmaController::class, 'brahma']);

Route::get('joaomartins', [JoaoController::class, 'joao']);

Route::get('/aldo', [AldoMouraController::class, 'aldete']);

Route::get('/soma', [SomaController::class, 'soma']);

Route::get('/testezinho', [TestTestPascalCaseController::class, 'teste1']);

Route::get('/livros', [LivroController::class, 'index']);
Route::get('/livros/criar', function(){
    return view('livros.criar');
});
Route::post('/livros', [LivroController::class, 'store']);