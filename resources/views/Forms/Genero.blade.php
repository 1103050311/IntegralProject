@extends('Layouts.Layout')
@section('title', content: 'Genero')
@section('content')
<x-card title="Genero" subtitle="Crear un nuevo genero." />
<form action="/Genero/create " method="POST">
    @csrf
    <div class="mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" required maxlength="50">
    </div>
    <button type="submit" class="btn btn-primary">Enviar</button>
    <a href="/Genero/consult" class="btn btn-info">Consultar</a>
</form>

@endsection