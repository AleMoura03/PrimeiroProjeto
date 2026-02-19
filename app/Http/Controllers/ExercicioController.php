<?php

namespace App\Http\Controller;

use Illuminate\Http\Request;

class ExercicioController extends Controller {
    public function exibirFormulario(){
        return view('exercicio')
    }

    public function clacularSoma(Request $request) {
        $valor1 = $request->input('valor1');
        $valor2 = $request->input('valor2');
        $soma = $valor1 + $valor2;
        return view('exercicio', {'soma' => $soma});
    }    

    public fuction calcularSub(Request $request){
        $valor1 = $request->input('valor1');
        $valor2 = $request->input('valor2');
        $soub = $valor1 - $valor2;
        return view('exercicio', {'sub' => $sub});
    }
}