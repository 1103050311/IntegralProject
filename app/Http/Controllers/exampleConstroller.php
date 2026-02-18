<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class exampleConstroller extends Controller
{
    public function Index()
    {
        return view('Home');
    }

    public function Curriculum()
    {
        return view('Curriculum');
    }

    public function Practica1()
    {
        return view('Practica1');
    }

    public function ResultP1(Request $request)
    {
        $number = $request->input('number');
        for ($i = 1; $i <= 10; $i++) {
            $results[] = $number * $i;
        }
        return view('ResultP1', compact('results', 'number'));
    }

    public function Practica2()
    {
        return view('Practica2');
    }

    public function Circulo()
    {
        return view('Circulo');
    }

    public function ResultadoCirculo(Request $request)
    {
        $radio = $request->input('radio');
        $area = pi() * pow($radio, 2);
        $perimeter = 2 * pi() * $radio;
        return $this->ResultP2('Circulo', $area, $perimeter, $radio);
    }
    public function Rectangulo()
    {
        return view('Rectangulo');
    }

    public function ResultadoRectangulo(Request $request)
    {
        $base = $request->input('base');
        $altura = $request->input('altura');
        $area = $base * $altura;
        $perimeter = 2 * ($base + $altura);
        return $this->ResultP2('Rectangulo', $area, $perimeter, $base, $altura);
    }

    public function Pentagono()
    {
        return view('Pentagono');
    }

    public function ResultadoPentagono(Request $request)
    {
        $lado = $request->input('lado');
        $apotema = $request->input('apotema');
        $area = (5 * $lado * $apotema) / 2;
        $perimeter = 5 * $lado;
        return $this->ResultP2('Pentagono', $area, $perimeter, $lado, $apotema);
    }

    public function ResultP2(string $figura, float $area, float $perimeter, float $dimension1 = null, float $dimension2 = null)
    {
        return view('ResultP2', compact('figura', 'area', 'perimeter', 'dimension1', 'dimension2'));
    }

}
