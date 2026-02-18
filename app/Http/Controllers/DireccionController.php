<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;
use App\Models\Direccion;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DireccionController extends Controller
{
    //
    public function Persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class);
    }
    public function index()
    {
        $personas = Persona::all();
        return view('Forms.FormDireccion', compact('personas'));
    }

    public function consultDireccion()
    {
        $direcciones = Direccion::all();

        return view('Forms.Consultas.Direcciones', compact('direcciones'));
    }

    public function consultDireccionesWithPersona()
    {
        $direcciones = Direccion::with('persona')->get();

        return $direcciones;
    }

    public function createDireccion(request $request)
    {
        $direccion = new Direccion();
        $direccion->calle = $request->input('calle');
        $direccion->colonia = $request->input('colonia');
        $direccion->ciudad = $request->input('ciudad');
        $direccion->estado = $request->input('estado');
        $direccion->pais = $request->input('pais');
        $direccion->numeroExterior = $request->input('numeroExterior');
        $direccion->numeroInterior = $request->input('numeroInterior');
        $direccion->codigoPostal = $request->input('codigoPostal');
        $direccion->persona_id = $request->input('persona_id');

        $direccion->save();

        return back();
    }
}
