<?php

use App\Services\NoticiasLaravel;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ejemplo', function (NoticiasLaravel $noticias) {
    return view('ejemplo', ['noticias' => $noticias->aleatorias()]);
})->name('ejemplo');
