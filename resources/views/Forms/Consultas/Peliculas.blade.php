@extends('Layouts.Layout')
@section('title', 'Consultar Películas')
@section('content')
<div class="container">
    <!-- Header -->
    <div class="text-center mb-4">
        <h1 class="display-5 fw-bold" style="color: #f5576c;">
            <i class="bi bi-film"></i> Todas las Películas
        </h1>
        <p class="lead text-muted">Catálogo completo de películas en el sistema</p>
    </div>

    <!-- Botón crear -->
    <div class="mb-4 text-end">
        <a href="/formPelicula/create" class="btn btn-danger btn-lg shadow">
            <i class="bi bi-plus-circle-fill"></i> Agregar Nueva Película
        </a>
    </div>

    <!-- Cards de Películas -->
    @if($peliculas->count() > 0)
    <div class="row g-4">
        @foreach ($peliculas as $pelicula)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm hover-card" style="border-radius: 15px; transition: all 0.3s;">
                <div class="card-header text-white py-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-film"></i> ID: {{ $pelicula->id }}
                    </h5>
                </div>
                <div class="card-body p-4">
                    <h4 class="card-title fw-bold mb-3" style="color: #f5576c;">
                        {{ $pelicula->titulo }}
                    </h4>

                    <div class="mb-2">
                        <i class="bi bi-person-video3 text-muted"></i>
                        <strong>Director:</strong>
                        <span class="text-muted">{{ $pelicula->director }}</span>
                    </div>

                    <div class="mb-2">
                        <i class="bi bi-calendar-event text-muted"></i>
                        <strong>Año:</strong>
                        <span class="badge bg-secondary">{{ $pelicula->añoDeEstreno }}</span>
                    </div>

                    @if($pelicula->genero)
                    <div class="mb-2">
                        <i class="bi bi-tags text-muted"></i>
                        <strong>Género:</strong>
                        <span class="badge bg-danger">{{ $pelicula->genero->nombre }}</span>
                    </div>
                    @endif
                </div>
                <div class="card-footer bg-light text-center">
                    <small class="text-muted">
                        <i class="bi bi-clock-history"></i> Película clásica
                    </small>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="alert alert-warning d-flex align-items-center" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <div>
            <strong>No hay películas registradas.</strong> Comienza agregando una nueva película.
        </div>
    </div>
    @endif

    <!-- Botón volver -->
    <div class="text-center mt-5">
        <a href="/" class="btn btn-outline-secondary btn-lg">
            <i class="bi bi-house"></i> Volver al Inicio
        </a>
    </div>
</div>

<style>
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
    }
</style>
@endsection