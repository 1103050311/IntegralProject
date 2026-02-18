@extends('Layouts.Layout')
@section('title', 'Generos de Peliculas')
@section('content')
<x-card title="Generos de Peliculas" subtitle="Aqui son mostradas los Generos de Peliculas de la DB." />
<table class="table">
    <thead>
        <tr>
            <th scope="col">ID</th>
            <th scope="col">Nombre</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($generos as $genero)
        <tr>
            <th scope="row">{{ $genero->id }}</th>
            <td>{{ $genero->nombre }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
<a href="/Genero" class="btn btn-primary">Crear</a>
@endsection