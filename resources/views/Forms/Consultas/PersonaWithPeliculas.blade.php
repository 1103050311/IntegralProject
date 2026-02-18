@extends('Layouts.Layout')
@section('title', 'Personas y Películas')
@section('content')
<div class="container">
    <div class="text-center mb-4">
        <h1 class="display-4 fw-bold" style="color: #2196F3;">
            <i class="bi bi-people-fill"></i> Personas y sus Películas Favoritas
        </h1>
        <p class="lead text-muted">Explora las películas favoritas de cada persona registrada</p>
    </div>

    @forelse ($personas as $persona)
    <div class="card shadow-sm mb-4 border-0" style="border-radius: 15px; overflow: hidden;">
        <!-- Header de la card con gradiente -->
        <div class="card-header text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 1.5rem;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="mb-0">
                        <i class="bi bi-person-circle"></i>
                        {{ $persona->nombre }} {{ $persona->apellidoPaterno }} {{ $persona->apellidoMaterno }}
                    </h3>
                </div>
                <div class="col-md-4 text-md-end">
                    <span class="badge bg-light text-dark">ID: {{ $persona->id }}</span>
                </div>
            </div>
        </div>

        <!-- Información de la persona -->
        <div class="card-body" style="background-color: #f8f9fa;">
            <div class="row mb-3">
                <div class="col-md-4">
                    <small class="text-muted d-block">Fecha de Nacimiento</small>
                    <strong><i class="bi bi-calendar-event text-primary"></i> {{ $persona->fechaDeNacimiento }}</strong>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">CURP</small>
                    <strong><i class="bi bi-card-text text-info"></i> {{ $persona->curp }}</strong>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">Género</small>
                    <strong><i class="bi bi-gender-ambiguous text-success"></i> {{ $persona->genero }}</strong>
                </div>
            </div>

            <!-- Sección de películas -->
            <hr>
            <h5 class="mb-3"><i class="bi bi-film text-danger"></i> Películas Favoritas</h5>

            @if($persona->peliculas->count() > 0)
            <div class="row g-3">
                @foreach ($persona->peliculas as $pelicula)
                <div class="col-md-6">
                    <div class="card h-100 border-start border-4 border-danger" style="border-radius: 10px;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="card-title fw-bold mb-0" style="color: #D32F2F;">
                                    <i class="bi bi-film"></i> {{ $pelicula->titulo }}
                                </h6>
                                <span class="badge bg-danger">ID: {{ $pelicula->id }}</span>
                            </div>
                            <p class="card-text mb-1">
                                <small class="text-muted">Director:</small>
                                <strong>{{ $pelicula->director }}</strong>
                            </p>
                            <p class="card-text mb-1">
                                <small class="text-muted">Año:</small>
                                <span class="badge bg-secondary">{{ $pelicula->añoDeEstreno }}</span>
                            </p>
                            @if($pelicula->genero)
                            <p class="card-text mb-0">
                                <small class="text-muted">Género:</small>
                                <span class="badge bg-info">{{ $pelicula->genero->nombre ?? 'N/A' }}</span>
                            </p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="alert alert-warning d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div>Esta persona aún no tiene películas favoritas registradas.</div>
            </div>
            @endif
        </div>
    </div>
    @empty
    <div class="alert alert-info text-center" role="alert">
        <i class="bi bi-info-circle-fill"></i> No hay personas registradas en el sistema.
    </div>
    @endforelse

    <div class="text-center mt-4">
        <a href="/formInfoPersonal/create" class="btn btn-lg btn-primary shadow">
            <i class="bi bi-plus-circle"></i> Crear Nueva Persona
        </a>
        <a href="/" class="btn btn-lg btn-outline-secondary shadow">
            <i class="bi bi-house"></i> Volver al Inicio
        </a>
    </div>
</div>
@endsection