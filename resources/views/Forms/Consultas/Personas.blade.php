@extends('Layouts.Layout')
@section('title', 'Consultar Personas')
@section('content')
<div class="container">
    <!-- Header -->
    <div class="text-center mb-4">
        <h1 class="display-5 fw-bold" style="color: #667eea;">
            <i class="bi bi-people-fill"></i> Todas las Personas
        </h1>
        <p class="lead text-muted">Listado completo de personas registradas en el sistema</p>
    </div>

    <!-- Botón crear -->
    <div class="mb-4 text-end">
        <a href="/formInfoPersonal/create" class="btn btn-primary btn-lg shadow">
            <i class="bi bi-person-plus-fill"></i> Crear Nueva Persona
        </a>
    </div>

    <!-- Cards de Personas -->
    @if($personas->count() > 0)
    <div class="row g-4">
        @foreach ($personas as $persona)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm hover-card" style="border-radius: 15px; transition: all 0.3s;">
                <div class="card-header text-white py-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-person-badge"></i> ID: {{ $persona->id }}
                    </h5>
                </div>
                <div class="card-body p-4">
                    <h4 class="card-title fw-bold mb-3" style="color: #667eea;">
                        {{ $persona->nombre }} {{ $persona->apellidoPaterno }} {{ $persona->apellidoMaterno }}
                    </h4>

                    <div class="mb-2">
                        <i class="bi bi-calendar3 text-muted"></i>
                        <strong>Fecha de Nacimiento:</strong>
                        <span class="text-muted">{{ $persona->fechaDeNacimiento }}</span>
                    </div>

                    <div class="mb-2">
                        <i class="bi bi-credit-card text-muted"></i>
                        <strong>CURP:</strong>
                        <span class="badge bg-secondary">{{ $persona->curp }}</span>
                    </div>

                    <div class="mb-2">
                        <i class="bi bi-gender-ambiguous text-muted"></i>
                        <strong>Género:</strong>
                        <span class="badge {{ $persona->genero == 'Masculino' ? 'bg-primary' : ($persona->genero == 'Femenino' ? 'bg-danger' : 'bg-info') }}">
                            {{ $persona->genero }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="alert alert-warning d-flex align-items-center" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <div>
            <strong>No hay personas registradas.</strong> Comienza creando una nueva persona.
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