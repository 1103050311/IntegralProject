@extends('Layouts.Layout')
@section('title', 'Personas y Direcciones')
@section('content')
<div class="container">
    <div class="text-center mb-4">
        <h1 class="display-4 fw-bold" style="color: #00BCD4;">
            <i class="bi bi-geo-alt-fill"></i> Personas y sus Direcciones
        </h1>
        <p class="lead text-muted">Consulta las direcciones registradas de cada persona</p>
    </div>

    @forelse ($personas as $persona)
    <div class="card shadow-sm mb-4 border-0" style="border-radius: 15px; overflow: hidden;">
        <!-- Header con gradiente verde/cyan -->
        <div class="card-header text-white" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); padding: 1.5rem;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="mb-0">
                        <i class="bi bi-person-badge"></i>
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

            <!-- Sección de direcciones -->
            <hr>
            <h5 class="mb-3"><i class="bi bi-house-door text-success"></i> Direcciones Registradas</h5>

            @if($persona->direcciones->count() > 0)
            <div class="row g-3">
                @foreach ($persona->direcciones as $direccion)
                <div class="col-md-6">
                    <div class="card h-100 border-start border-4 border-success" style="border-radius: 10px;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h6 class="fw-bold text-success mb-0">
                                    <i class="bi bi-pin-map-fill"></i> Dirección #{{ $loop->iteration }}
                                </h6>
                                <span class="badge bg-success">ID: {{ $direccion->id }}</span>
                            </div>

                            <div class="mb-2">
                                <i class="bi bi-signpost text-muted"></i>
                                <strong>{{ $direccion->calle }}</strong>
                                #{{ $direccion->numeroExterior }}
                                @if($direccion->numeroInterior)
                                Int. {{ $direccion->numeroInterior }}
                                @endif
                            </div>

                            <div class="mb-2">
                                <i class="bi bi-buildings text-muted"></i>
                                Col. {{ $direccion->colonia }}
                            </div>

                            <div class="mb-2">
                                <i class="bi bi-mailbox text-muted"></i>
                                C.P. <span class="badge bg-secondary">{{ $direccion->codigoPostal }}</span>
                            </div>

                            <div class="mb-0">
                                <i class="bi bi-geo-fill text-muted"></i>
                                {{ $direccion->ciudad }}, {{ $direccion->estado }}, {{ $direccion->pais }}
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="alert alert-warning d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div>Esta persona aún no tiene direcciones registradas.</div>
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
        <a href="/formDireccion/create" class="btn btn-lg btn-success shadow">
            <i class="bi bi-plus-circle"></i> Crear Nueva Dirección
        </a>
        <a href="/formInfoPersonal/create" class="btn btn-lg btn-outline-primary shadow">
            <i class="bi bi-person-plus"></i> Crear Persona
        </a>
        <a href="/" class="btn btn-lg btn-outline-secondary shadow">
            <i class="bi bi-house"></i> Volver al Inicio
        </a>
    </div>
</div>
@endsection