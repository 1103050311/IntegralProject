@extends('Layouts.Layout')
@section('title', 'Nueva Película')
@section('content')
<div class="container">
    <div class="card shadow-lg border-0" style="border-radius: 20px; overflow: hidden;">
        <!-- Header del formulario con gradiente rojo -->
        <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <h2 class="mb-0 fw-bold">
                <i class="bi bi-film"></i> Nueva Película
            </h2>
            <p class="mb-0 mt-2">Agrega una película al catálogo</p>
        </div>

        <div class="card-body p-4" style="background: linear-gradient(to bottom, #ffffff 0%, #fff5f7 100%);">
            <form action="/formPelicula/store" method="POST">
                @csrf

                <!-- Sección Información de la Película -->
                <div class="mb-4">
                    <h5 class="border-bottom pb-2 mb-3 text-danger">
                        <i class="bi bi-camera-reels-fill"></i> Información de la Película
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="titulo" class="form-label fw-semibold">
                                <i class="bi bi-film text-danger"></i> Título de la Película
                            </label>
                            <input type="text" class="form-control shadow-sm" id="titulo" name="titulo" required maxlength="50" placeholder="Ej: El Padrino">
                        </div>
                        <div class="col-md-12">
                            <label for="director" class="form-label fw-semibold">
                                <i class="bi bi-person-video3 text-danger"></i> Director
                            </label>
                            <input type="text" class="form-control shadow-sm" id="director" name="director" required maxlength="50" placeholder="Ej: Francis Ford Coppola">
                        </div>
                    </div>
                </div>

                <!-- Sección Detalles -->
                <div class="mb-4">
                    <h5 class="border-bottom pb-2 mb-3 text-primary">
                        <i class="bi bi-info-circle-fill"></i> Detalles
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="anioDeEstreno" class="form-label fw-semibold">
                                <i class="bi bi-calendar-event text-primary"></i> Año de Estreno
                            </label>
                            <input type="number" class="form-control shadow-sm" id="anioDeEstreno" name="anioDeEstreno" required max="2026" min="1888" placeholder="2024">
                            <small class="text-muted">Entre 1888 y 2026</small>
                        </div>
                        <div class="col-md-6">
                            <label for="genero" class="form-label fw-semibold">
                                <i class="bi bi-tags text-primary"></i> Género
                            </label>
                            <select class="form-select shadow-sm" name="genero" id="genero" required>
                                <option value="" selected disabled>Selecciona un género...</option>
                                @foreach ($generos as $genero)
                                <option value="{{ $genero->id }}">{{ $genero->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Info box -->
                <div class="alert alert-info d-flex align-items-center mb-4" role="alert">
                    <i class="bi bi-lightbulb-fill me-2"></i>
                    <div>
                        <strong>¿No encuentras el género?</strong> Puedes crear uno nuevo haciendo clic en el botón "Crear Nuevo Género" abajo.
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                    <button type="submit" class="btn btn-danger btn-lg px-5 shadow">
                        <i class="bi bi-send-fill"></i> Guardar Película
                    </button>
                    <a href="/formPelicula/consult" class="btn btn-info btn-lg px-5 shadow">
                        <i class="bi bi-search"></i> Consultar
                    </a>
                    <a href="/Genero" class="btn btn-success btn-lg px-5 shadow">
                        <i class="bi bi-plus-circle"></i> Crear Nuevo Género
                    </a>
                </div>

                <div class="text-center mt-3">
                    <a href="/" class="btn btn-outline-secondary">
                        <i class="bi bi-house"></i> Volver al Inicio
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .form-control:focus,
    .form-select:focus {
        border-color: #f5576c;
        box-shadow: 0 0 0 0.25rem rgba(245, 87, 108, 0.25);
    }
</style>
@endsection