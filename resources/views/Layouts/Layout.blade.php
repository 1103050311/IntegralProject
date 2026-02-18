<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <title>@yield('title')</title>
    @yield('style')
</head>

<body style="background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%); min-height: 100vh;">
    <nav class="navbar navbar-expand-lg shadow-sm" style="background: linear-gradient(135deg, #2196F3 0%, #00BCD4 100%); position: sticky; top: 0; z-index: 1000;">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-white" href="/">
                <i class="bi bi-globe"></i> MI WEB
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="/">
                            <i class="bi bi-house-door"></i> Home
                        </a>
                    </li>

                    <!-- Dropdown: Practica 1 -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-calculator"></i> Practica 1
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <h6 class="dropdown-header">Tablas de Multiplicar</h6>
                            </li>
                            <li><a class="dropdown-item" href="/Practica1"><i class="bi bi-calculator-fill"></i> Calcular Tabla</a></li>
                        </ul>
                    </li>

                    <!-- Dropdown: Practica 2 -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-triangle"></i> Practica 2
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <h6 class="dropdown-header">Figuras Geométricas</h6>
                            </li>
                            <li><a class="dropdown-item" href="/Practica2"><i class="bi bi-grid"></i> Ver Todas</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="/Practica2/Circulo"><i class="bi bi-circle"></i> Círculo</a></li>
                            <li><a class="dropdown-item" href="/Practica2/Rectangulo"><i class="bi bi-square"></i> Rectángulo</a></li>
                            <li><a class="dropdown-item" href="/Practica2/Pentagono"><i class="bi bi-pentagon"></i> Pentágono</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="/Curriculum"><i class="bi bi-person-badge"></i> Curriculum</a>
                    </li>

                    <!-- Dropdown: Formularios -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-file-earmark-text"></i> Formularios
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/formInfoPersonal/create"><i class="bi bi-person"></i> Información Personal</a></li>
                            <li><a class="dropdown-item" href="/formPelicula/create"><i class="bi bi-film"></i> Películas</a></li>
                            <li><a class="dropdown-item" href="/formDireccion/create"><i class="bi bi-geo-alt"></i> Direcciones</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="/Genero"><i class="bi bi-tags"></i> Géneros</a></li>
                        </ul>
                    </li>

                    <!-- Dropdown: Consultas -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-search"></i> Consultas
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <h6 class="dropdown-header">Personas</h6>
                            </li>
                            <li><a class="dropdown-item" href="/formInfoPersonal/consult">Ver Todas las Personas</a></li>
                            <li><a class="dropdown-item" href="/formInfoPersonal/consultWithDirecciones">Personas con Direcciones</a></li>
                            <li><a class="dropdown-item" href="/formInfoPersonal/consultWithPeliculas">Personas con Películas</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <h6 class="dropdown-header">Películas</h6>
                            </li>
                            <li><a class="dropdown-item" href="/formPelicula/consult">Ver Todas las Películas</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <h6 class="dropdown-header">Direcciones</h6>
                            </li>
                            <li><a class="dropdown-item" href="/formDireccion/consult">Ver Todas las Direcciones</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="/Genero/consult"><i class="bi bi-tags"></i> Ver Géneros</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div> @yield('container1')</div>
    <div class="container py-4">
        <div class="row">
            <div class="col-12">@yield('content')</div>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>