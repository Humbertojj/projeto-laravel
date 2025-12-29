<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    public function mostrar($id)
        {
            $nome = "Humberto J.";
        return view('produto', [
            'id' => $id,
            'nome' => $nome
        ]);

    }
}
