-- Active: 1751864988696@@127.0.0.1@3306@integralproject
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\exampleConstroller;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\PeliculaController;
use App\Http\Controllers\DireccionController;
use App\Http\Controllers\GeneroController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [exampleConstroller::class, 'Index']);

Route::get('/Curriculum', [exampleConstroller::class, 'Curriculum']);

Route::get('/Practica1', [exampleConstroller::class, 'Practica1']);

Route::get('/Practica1/{number}', [exampleConstroller::class, 'ResultP1']);

Route::get('/Practica2', [exampleConstroller::class, 'Practica2']);

Route::get('/Practica2/Circulo', [exampleConstroller::class, 'Circulo']);

Route::get('/Practica2/Rectangulo', [exampleConstroller::class, 'Rectangulo']);

Route::get('/Practica2/Pentagono', [exampleConstroller::class, 'Pentagono']);

Route::get('/Practica2/Circulo/{radio}', [exampleConstroller::class, 'ResultadoCirculo']);

Route::get('/Practica2/Rectangulo/{base}/{altura}', [exampleConstroller::class, 'ResultadoRectangulo']);

Route::get('/Practica2/Pentagono/{lado}/{apotema}', [exampleConstroller::class, 'ResultadoPentagono']);

//

Route::get('/formInfoPersonal/consult', [PersonaController::class, 'consultPersonas']);
Route::get('/formInfoPersonal/consultWithDirecciones', [PersonaController::class, 'consultPersonaWithDirecciones']);
Route::get('/formInfoPersonal/consultWithPeliculas', [PersonaController::class, 'consultPersonaWithPeliculas']);
Route::get('/formInfoPersonal/create', [PersonaController::class, 'index']);
Route::post('/formInfoPersonal/store', [PersonaController::class, 'createPersona']);



Route::get('/formPelicula/consult', [PeliculaController::class, 'consultPeliculas']);
Route::get('/formPelicula/consultWithPersona', [PeliculaController::class, 'consultPeliculasWithPersona']);
Route::get('/formPelicula/create', [PeliculaController::class, 'index']);
Route::post('/formPelicula/store', [PeliculaController::class, 'createPelicula']);



Route::get('/formDireccion/consult', [DireccionController::class, 'consultDireccion']);
Route::get('/formDireccion/consultWithPersona', [DireccionController::class, 'consultDireccionesWithPersona']);
Route::get('/formDireccion/create', [DireccionController::class, 'index']);
Route::post('/formDireccion/store', [DireccionController::class, 'createDireccion']);


Route::get('/Genero', [GeneroController::class, 'index']);
Route::post('/Genero/create', [GeneroController::class, 'createGenero']);
Route::get('/Genero/consult', [GeneroController::class, 'consultGeneros']);
