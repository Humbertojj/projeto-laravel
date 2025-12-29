<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function mostrar($id)
    {
        return view('cliente', [
            'id' =>$id
        ]);
    }
}
