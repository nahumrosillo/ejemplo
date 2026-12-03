<?php

use App\Services\NoticiasLaravel;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ejemplo', function (NoticiasLaravel $noticias) {
    return view('ejemplo', ['noticias' => $noticias->aleatorias()]);
})->name('ejemplo');

Route::view('/contacto', 'contacto')->name('contacto');

Route::post('/contacto', function () {
    return redirect()->route('contacto');
})->name('contacto.enviar');
