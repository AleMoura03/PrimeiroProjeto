<?php

use Illuminate\Support\Facades\Route;

Route::get('/paginainicial', function () {
    return view('welcome');
});

Route:: get('/exercicio', function() {
    return view('exercicio');
});

Route:: post('resposta', function (Request $request) {
    $valor1 = $_POST['valor1'];
    $valor2 = $_POST['valor2'];
    $soma = $valor1 + $valor2;
    return ("A soma é: $soma");
});