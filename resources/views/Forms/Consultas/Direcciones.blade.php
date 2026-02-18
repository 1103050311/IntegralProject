@extends('Layouts.Layout')
@section('title', 'Consultar Direcciones')
@section('content')
<div class="container">
    <!-- Header -->
    <div class="text-center mb-4">
        <h1 class="display-5 fw-bold" style="color: #43e97b;">
            <i class="bi bi-geo-alt-fill"></i> Todas las Direcciones
        </h1>
        <p class="lead text-muted">Listado completo de direcciones registradas en el sistema</p>
    </div>

    <!-- Botón crear -->
    <div class="mb-4 text-end">
        <a href="/formDireccion/create" class="btn btn-success btn-lg shadow">
            <i class="bi bi-plus-circle-fill"></i> Registrar Nueva Dirección
        </a>
    </div>

    <!-- Cards de Direcciones -->
    @if($direcciones->count() > 0)
    <div class="row g-4">
        @foreach ($direcciones as $direccion)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border-0 shadow-sm hover-card" style="border-radius: 15px; transition: all 0.3s;">
                <div class="card-header text-white py-3" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-pin-map-fill"></i> Dirección ID: {{ $direccion->id }}
                    </h5>
                </div>
                <div class="card-body p-4">
                    <!-- Dirección completa -->
                    <h5 class="card-title fw-bold mb-3" style="color: #11998e;">
                        <i class="bi bi-signpost"></i> {{ $direccion->calle }} #{{ $direccion->numeroExterior }}
                        @if($direccion->numeroInterior)
                        Int. {{ $direccion->numeroInterior }}
                        @endif
                    </h5>

                    <div class="mb-2">
                        <i class="bi bi-buildings text-muted"></i>
                        <strong>Colonia:</strong>
                        <span class="text-muted">{{ $direccion->colonia }}</span>
                    </div>

                    <div class="mb-2">
                        <i class="bi bi-mailbox text-muted"></i>
                        <strong>C.P.:</strong>
                        <span class="badge bg-info">{{ $direccion->codigoPostal }}</span>
                    </div>

                    <div class="mb-2">
                        <i class="bi bi-geo text-muted"></i>
                        <strong>Ciudad:</strong>
                        <span class="text-muted">{{ $direccion->ciudad }}, {{ $direccion->estado }}</span>
                    </div>

                    <div class="mb-3">
                        <i class="bi bi-flag text-muted"></i>
                        <strong>País:</strong>
                        <span class="badge bg-secondary">{{ $direccion->pais }}</span>
                    </div>

                    <hr>

                    @if($direccion->persona)
                    <div class="mt-3">
                        <i class="bi bi-person-circle text-success"></i>
                        <strong>Propietario:</strong>
                        <span class="badge bg-success">{{ $direccion->persona->nombre }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="alert alert-warning d-flex align-items-center" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <div>
            <strong>No hay direcciones registradas.</strong> Comienza creando una nueva dirección.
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