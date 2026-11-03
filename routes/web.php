<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('site.principal');
});

Route::get('/sobre-nos', function () {
    return view('site.sobrenos');
});

Route::get('/contato', function () {
    return view('site.contato');
});

// Rota com recebimento de parâmetros com expressões regulares
Route::get('/contato/{nome}/{categoria_id}', function (string $nome, int $categoria_id) {
    echo "Estamos aqui: ".$nome." - ".$categoria_id;
})->where('categoria_id', '[0-9]+')->where('nome', '[A-Za-z]+');