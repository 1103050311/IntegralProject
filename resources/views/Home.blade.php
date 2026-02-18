@extends('Layouts.Layout')
@section('title', 'Home')

@section('container1')
<!-- Hero Section con gradiente fresco -->
<div class="container-fluid text-white py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 500px;">
    <div class="container">
        <div class="row align-items-center justify-content-center text-center py-5">
            <div class="col-lg-8">
                <h1 class="display-3 fw-bold mb-4 animate__animated animate__fadeInDown">
                    <i class="bi bi-globe2"></i> Bienvenido a Mi Sitio Web
                </h1>
                <p class="lead fs-4 mb-4">
                    Proyecto integral desarrollado con Laravel y Bootstrap
                </p>
                <p class="mb-4 opacity-75">
                    Explora nuestras funcionalidades de gestión de personas, películas y direcciones
                </p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="/formInfoPersonal/create" class="btn btn-light btn-lg shadow">
                        <i class="bi bi-person-plus-fill"></i> Crear Persona
                    </a>
                    <a href="/formPelicula/create" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-film"></i> Agregar Película
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="container my-5">
    <!-- Sección de Prácticas -->
    <div class="text-center mb-5">
        <h2 class="display-5 fw-bold mb-3" style="color: #667eea;">
            <i class="bi bi-code-square"></i> Prácticas de Desarrollo
        </h2>
        <p class="lead text-muted">Ejercicios y ejemplos implementados en el proyecto</p>
    </div>

    <div class="row g-4 mb-5">
        <!-- Práctica 1 -->
        <div class="col-md-4">
            <a href="/Practica1" class="text-decoration-none">
                <div class="card h-100 border-0 shadow-sm hover-card" style="border-radius: 15px; overflow: hidden; transition: all 0.3s;">
                    <div class="card-header text-white py-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <h4 class="mb-0 fw-bold">
                            <i class="bi bi-calculator-fill"></i> Práctica 1
                        </h4>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-3" style="color: #f5576c;">Tablas de Multiplicar</h5>
                        <p class="card-text text-muted">
                            Resolución de ecuaciones de primer grado con una incógnita. Ejercicios matemáticos interactivos.
                        </p>
                        <div class="mt-3">
                            <span class="badge bg-danger">Matemáticas</span>
                            <span class="badge bg-primary">Álgebra</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Práctica 2 -->
        <div class="col-md-4">
            <a href="/Practica2" class="text-decoration-none">
                <div class="card h-100 border-0 shadow-sm hover-card" style="border-radius: 15px; overflow: hidden; transition: all 0.3s;">
                    <div class="card-header text-white py-3" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <h4 class="mb-0 fw-bold">
                            <i class="bi bi-triangle-fill"></i> Práctica 2
                        </h4>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-3" style="color: #00f2fe;">Área y Perímetro</h5>
                        <p class="card-text text-muted">
                            Cálculo del área y perímetro de diferentes figuras geométricas. Geometría práctica.
                        </p>
                        <div class="mt-3">
                            <span class="badge bg-info">Geometría</span>
                            <span class="badge bg-cyan">Formas</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Curriculum -->
        <div class="col-md-4">
            <a href="/Curriculum" class="text-decoration-none">
                <div class="card h-100 border-0 shadow-sm hover-card" style="border-radius: 15px; overflow: hidden; transition: all 0.3s;">
                    <div class="card-header text-white py-3" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                        <h4 class="mb-0 fw-bold">
                            <i class="bi bi-person-badge-fill"></i> Curriculum
                        </h4>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-3" style="color: #43e97b;">Angel Gabriel Valenzuela</h5>
                        <p class="card-text text-muted">
                            Información personal, historial académico, experiencia laboral y habilidades profesionales.
                        </p>
                        <div class="mt-3">
                            <span class="badge bg-success">CV</span>
                            <span class="badge bg-secondary">Perfil</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Sección de Gestión de Datos -->
    <div class="text-center mb-5 mt-5">
        <h2 class="display-5 fw-bold mb-3" style="color: #2196F3;">
            <i class="bi bi-database-fill"></i> Gestión de Datos
        </h2>
        <p class="lead text-muted">Sistema completo de administración de información</p>
    </div>

    <div class="row g-4">
        <!-- Personas -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-people-fill" style="font-size: 3rem; color: #667eea;"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Personas</h4>
                    <p class="text-muted mb-4">Gestión completa de información personal con relaciones a películas y direcciones</p>
                    <div class="d-grid gap-2">
                        <a href="/formInfoPersonal/create" class="btn btn-outline-primary">
                            <i class="bi bi-plus-circle"></i> Crear
                        </a>
                        <a href="/formInfoPersonal/consult" class="btn btn-outline-secondary">
                            <i class="bi bi-search"></i> Consultar
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Películas -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-film" style="font-size: 3rem; color: #f5576c;"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Películas</h4>
                    <p class="text-muted mb-4">Catálogo de películas con géneros y relación con personas que las han marcado como favoritas</p>
                    <div class="d-grid gap-2">
                        <a href="/formPelicula/create" class="btn btn-outline-danger">
                            <i class="bi bi-plus-circle"></i> Crear
                        </a>
                        <a href="/formPelicula/consult" class="btn btn-outline-secondary">
                            <i class="bi bi-search"></i> Consultar
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Direcciones -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <i class="bi bi-geo-alt-fill" style="font-size: 3rem; color: #43e97b;"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Direcciones</h4>
                    <p class="text-muted mb-4">Registro de ubicaciones físicas asociadas a personas del sistema</p>
                    <div class="d-grid gap-2">
                        <a href="/formDireccion/create" class="btn btn-outline-success">
                            <i class="bi bi-plus-circle"></i> Crear
                        </a>
                        <a href="/formDireccion/consult" class="btn btn-outline-secondary">
                            <i class="bi bi-search"></i> Consultar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Info -->
    <div class="text-center mt-5 pt-5 pb-4">
        <p class="text-muted">
            <i class="bi bi-code-slash"></i> Desarrollado con Laravel, Bootstrap 5 y MySQL
        </p>
    </div>
</div>

<style>
    .hover-card {
        transform: translateY(0);
    }

    .hover-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2) !important;
    }

    .badge.bg-cyan {
        background-color: #00bcd4 !important;
    }
</style>
@endsection