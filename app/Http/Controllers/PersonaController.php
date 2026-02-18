<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\Pelicula;

class PersonaController extends Controller
{


    public function index()
    {
        $peliculas = Pelicula::all();
        return view('Forms.FormInfoPersonal', compact('peliculas'));
    }

    public function consultPersonas()
    {
        $personas = Persona::all();

        return view('Forms.Consultas.Personas', compact('personas'));
    }

    public function consultPersonaWithDirecciones()
    {
        $personas = Persona::with('direcciones')->get();

        return view('Forms.Consultas.PersonaWithDirecciones', compact('personas'));
    }

    public function consultPersonaWithPeliculas()
    {
        $personas = Persona::with('peliculas')->get();

        return view('Forms.Consultas.PersonaWithPeliculas', compact('personas'));
    }

    public function createPersona(request $request)
    {
        $persona = new Persona();
        $persona->nombre = $request->input('nombre');
        $persona->apellidoPaterno = $request->input('apellidoPaterno');
        $persona->apellidoMaterno = $request->input('apellidoMaterno');
        $persona->fechaDeNacimiento = $request->input('fechaNacimiento');
        $persona->curp = $request->input('curp');
        $persona->genero = $request->input('genero');

        $persona->save();
        if ($request->has('peliculas')) {
            $persona->peliculas()->sync($request->input('peliculas'));
        }

        return back();
    }
}
