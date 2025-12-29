<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $nome = 'Humberto';
        $curso = 'Laravel do zero';

        return view('home', [
            'nome' => $nome,
            'curso' =>$curso
        ]);
    }
}
