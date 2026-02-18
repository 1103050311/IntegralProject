@extends('Layouts.Layout')
@section('title', 'Información Personal')
@section('content')
<div class="container">
    <div class="card shadow-lg border-0" style="border-radius: 20px; overflow: hidden;">
        <!-- Header del formulario -->
        <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <h2 class="mb-0 fw-bold">
                <i class="bi bi-person-plus-fill"></i> Información Personal
            </h2>
            <p class="mb-0 mt-2">Completa el formulario con tus datos personales y películas favoritas</p>
        </div>

        <div class="card-body p-4" style="background: linear-gradient(to bottom, #ffffff 0%, #f8f9fa 100%);">
            <form action="/formInfoPersonal/store" method="POST">
                @csrf

                <!-- Sección Datos Personales -->
                <div class="mb-4">
                    <h5 class="border-bottom pb-2 mb-3 text-primary">
                        <i class="bi bi-person-lines-fill"></i> Datos Personales
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="nombre" class="form-label fw-semibold">
                                <i class="bi bi-person text-primary"></i> Nombre
                            </label>
                            <input type="text" class="form-control shadow-sm" id="nombre" name="nombre" required maxlength="50" placeholder="Juan">
                        </div>
                        <div class="col-md-4">
                            <label for="apellidoPaterno" class="form-label fw-semibold">
                                <i class="bi bi-person text-primary"></i> Apellido Paterno
                            </label>
                            <input type="text" class="form-control shadow-sm" id="apellidoPaterno" name="apellidoPaterno" required maxlength="50" placeholder="Pérez">
                        </div>
                        <div class="col-md-4">
                            <label for="apellidoMaterno" class="form-label fw-semibold">
                                <i class="bi bi-person text-primary"></i> Apellido Materno
                            </label>
                            <input type="text" class="form-control shadow-sm" id="apellidoMaterno" name="apellidoMaterno" required maxlength="50" placeholder="García">
                        </div>
                    </div>
                </div>

                <!-- Sección Información Adicional -->
                <div class="mb-4">
                    <h5 class="border-bottom pb-2 mb-3 text-info">
                        <i class="bi bi-info-circle-fill"></i> Información Adicional
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="fechaNacimiento" class="form-label fw-semibold">
                                <i class="bi bi-calendar-event text-info"></i> Fecha de Nacimiento
                            </label>
                            <input type="date" class="form-control shadow-sm" id="fechaNacimiento" name="fechaNacimiento" required>
                        </div>
                        <div class="col-md-4">
                            <label for="curp" class="form-label fw-semibold">
                                <i class="bi bi-card-text text-info"></i> CURP
                            </label>
                            <input type="text" class="form-control shadow-sm" id="curp" name="curp" required maxlength="18" placeholder="ABCD123456HDFRRL01">
                        </div>
                        <div class="col-md-4">
                            <label for="genero" class="form-label fw-semibold">
                                <i class="bi bi-gender-ambiguous text-info"></i> Género
                            </label>
                            <input type="text" class="form-control shadow-sm" id="genero" name="genero" required maxlength="20" placeholder="Masculino/Femenino">
                        </div>
                    </div>
                </div>

                <!-- Sección Películas Favoritas -->
                <div class="mb-4">
                    <h5 class="border-bottom pb-2 mb-3 text-danger">
                        <i class="bi bi-film"></i> Películas Favoritas
                    </h5>
                    <p class="text-muted small mb-3">
                        <i class="bi bi-hand-index"></i> Selecciona tus películas favoritas (puedes elegir varias)
                    </p>
                    <div class="row g-2">
                        @foreach ($peliculas as $pelicula)
                        <div class="col-md-6 col-lg-4">
                            <div class="form-check p-3 border rounded shadow-sm h-100" style="background-color: #fff3e0; transition: all 0.3s;">
                                <input class="form-check-input" type="checkbox" value="{{ $pelicula->id }}" id="pelicula_{{ $pelicula->id }}" name="peliculas[]">
                                <label class="form-check-label fw-semibold" for="pelicula_{{ $pelicula->id }}" style="cursor: pointer;">
                                    <i class="bi bi-camera-reels text-danger"></i> {{ $pelicula->titulo }}
                                </label>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Botones de Acción -->
                <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                    <button type="submit" class="btn btn-primary btn-lg px-5 shadow">
                        <i class="bi bi-send-fill"></i> Enviar
                    </button>
                    <a href="/formInfoPersonal/consult" class="btn btn-info btn-lg px-5 shadow">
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
    .form-check:hover {
        background-color: #ffe0b2 !important;
        transform: translateY(-2px);
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
    }
</style>
@endsection