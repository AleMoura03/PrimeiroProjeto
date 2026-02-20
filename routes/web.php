<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\ExercicioController;

Route::get('/paginainicial', function () {
    return view('welcome');
});

Route:: get('/exercicio',[ExercicioController::class, 'exibirFormulario']);

Route:: post('/resposta', [ExercicioController::class, 'calcularSoma']);

//Rota para abrir o formulario do exercicio 2
Route::get('exercicio2' , [ExercicioController::class, 'exibirFormulario2']);

//Rota para receber os dados do formulario de exercicio 2
Route::post('/resposta2' , [ExercicioController::class, 'calcularSub']);
?>