<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FormularioController extends Controller
{
    public function form()
    {
        return view('formulario');
    }

    public function enviar(Request $request)
    {
        $request->validate([
            'nome' => 'required|min:3',
            'email' => 'required|email',    
        ], [
            'nome.required' => 'O nome é obrigatório',
            'nome.min'      => 'O nome deve ter pelo menos 3 caracteres',
            'email.required'=> 'O email é obrigatório',
            'email.email'   => 'Informe um email válido',
        ]);
        
        return view('formulario-resposta', [
            'nome' => $request->nome,
            'email' => $request->email
        ]);
    }
}
