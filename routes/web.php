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
