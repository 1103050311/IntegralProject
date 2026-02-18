<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelicula;
use App\Models\Genero;
use App\Models\Persona;

class PeliculaController extends Controller
{
    //

    public function index()
    {
        $generos = Genero::all();
        return view('Forms.FormPelicula', compact('generos'));
    }

    public function consultPeliculas()
    {
        $peliculas = Pelicula::all();

        return view('Forms.Consultas.Peliculas', compact('peliculas'));
    }

    public function consultPeliculasWithPersona()
    {
        $peliculas = Pelicula::with('persona')->get();

        return $peliculas;
    }

    public function createPelicula(request $request)
    {
        $pelicula = new Pelicula();
        $pelicula->titulo = $request->input('titulo');
        $pelicula->director = $request->input('director');
        $pelicula->añoDeEstreno = $request->input('anioDeEstreno');
        $pelicula->genero_id = $request->input('genero');

        $pelicula->save();

        return back();
    }
}
