@extends('Layouts.Layout')
@section('title', 'Nueva Dirección')
@section('content')
<div class="container">
    <div class="card shadow-lg border-0" style="border-radius: 20px; overflow: hidden;">
        <!-- Header del formulario con gradiente verde -->
        <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
            <h2 class="mb-0 fw-bold">
                <i class="bi bi-geo-alt-fill"></i> Nueva Dirección
            </h2>
            <p class="mb-0 mt-2">Registra una nueva dirección en el sistema</p>
        </div>

        <div class="card-body p-4" style="background: linear-gradient(to bottom, #ffffff 0%, #f8f9fa 100%);">
            <form action="/formDireccion/store" method="POST">
                @csrf

                <!-- Sección Ubicación -->
                <div class="mb-4">
                    <h5 class="border-bottom pb-2 mb-3 text-success">
                        <i class="bi bi-signpost-2-fill"></i> Ubicación
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="calle" class="form-label fw-semibold">
                                <i class="bi bi-signpost text-success"></i> Calle
                            </label>
                            <input type="text" class="form-control shadow-sm" id="calle" name="calle" required maxlength="100" placeholder="Av. Principal">
                        </div>
                        <div class="col-md-2">
                            <label for="numeroExterior" class="form-label fw-semibold">
                                <i class="bi bi-hash text-success"></i> No. Ext.
                            </label>
                            <input type="text" class="form-control shadow-sm" id="numeroExterior" name="numeroExterior" required maxlength="10" placeholder="123">
                        </div>
                        <div class="col-md-2">
                            <label for="numeroInterior" class="form-label fw-semibold">
                                <i class="bi bi-hash text-success"></i> No. Int.
                            </label>
                            <input type="text" class="form-control shadow-sm" id="numeroInterior" name="numeroInterior" maxlength="10" placeholder="A">
                            <small class="text-muted">Opcional</small>
                        </div>
                    </div>
                </div>

                <!-- Sección Detalles -->
                <div class="mb-4">
                    <h5 class="border-bottom pb-2 mb-3 text-info">
                        <i class="bi bi-building"></i> Detalles del Domicilio
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="colonia" class="form-label fw-semibold">
                                <i class="bi bi-buildings text-info"></i> Colonia
                            </label>
                            <input type="text" class="form-control shadow-sm" id="colonia" name="colonia" required maxlength="50" placeholder="Centro">
                        </div>
                        <div class="col-md-6">
                            <label for="codigoPostal" class="form-label fw-semibold">
                                <i class="bi bi-mailbox text-info"></i> Código Postal
                            </label>
                            <input type="text" class="form-control shadow-sm" id="codigoPostal" name="codigoPostal" required maxlength="10" placeholder="12345">
                        </div>
                    </div>
                </div>

                <!-- Sección Localidad -->
                <div class="mb-4">
                    <h5 class="border-bottom pb-2 mb-3 text-primary">
                        <i class="bi bi-geo-fill"></i> Localidad
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="ciudad" class="form-label fw-semibold">
                                <i class="bi bi-buildings text-primary"></i> Ciudad
                            </label>
                            <input type="text" class="form-control shadow-sm" id="ciudad" name="ciudad" required maxlength="50" placeholder="Hermosillo">
                        </div>
                        <div class="col-md-4">
                            <label for="estado" class="form-label fw-semibold">
                                <i class="bi bi-map text-primary"></i> Estado
                            </label>
                            <input type="text" class="form-control shadow-sm" id="estado" name="estado" required maxlength="50" placeholder="Sonora">
                        </div>
                        <div class="col-md-4">
                            <label for="pais" class="form-label fw-semibold">
                                <i class="bi bi-flag text-primary"></i> País
                            </label>
                            <input type="text" class="form-control shadow-sm" id="pais" name="pais" required maxlength="50" placeholder="México" value="México">
                        </div>
                    </div>
                </div>

                <!-- Sección Asignar Persona -->
                <div class="mb-4">
                    <h5 class="border-bottom pb-2 mb-3 text-warning">
                        <i class="bi bi-person-check-fill"></i> Asignar a Persona
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="persona_id" class="form-label fw-semibold">
                                <i class="bi bi-person text-warning"></i> Selecciona la Persona
                            </label>
                            <select class="form-select shadow-sm" id="persona_id" name="persona_id" required>
                                <option value="" selected disabled>Selecciona una persona...</option>
                                @foreach($personas as $persona)
                                <option value="{{ $persona->id }}">
                                    {{ $persona->nombre }} {{ $persona->apellidoPaterno }} {{ $persona->apellidoMaterno }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                    <button type="submit" class="btn btn-success btn-lg px-5 shadow">
                        <i class="bi bi-send-fill"></i> Guardar Dirección
                    </button>
                    <a href="/formDireccion/consult" class="btn btn-info btn-lg px-5 shadow">
                        <i class="bi bi-search"></i> Consultar
                    </a>
                    <a href="/" class="btn btn-outline-secondary btn-lg px-5">
                        <i class="bi bi-house"></i> Inicio
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .form-control:focus,
    .form-select:focus {
        border-color: #11998e;
        box-shadow: 0 0 0 0.25rem rgba(17, 153, 142, 0.25);
    }
</style>
@endsection