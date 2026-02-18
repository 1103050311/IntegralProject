<?php

namespace App\Http\Controllers;

use App\Models\Genero;

use Illuminate\Http\Request;

class GeneroController extends Controller
{
    public function index()
    {
        return view('Forms.Genero');
    }
    public function createGenero(Request $request)
    {
        $genero = new Genero();
        $genero->nombre = $request->nombre;
        $genero->save();
        return back();
    }

    public function consultGeneros()
    {
        $generos = Genero::all();
        return view('Forms.Consultas.Generos', compact('generos'));
    }
}
