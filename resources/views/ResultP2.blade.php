@extends('Layouts.Layout')
@section('title', 'Resultado Práctica 2')
@section('content')
<div class="container-fluid py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <!-- Card Principal con Gradiente -->
            <div class="card border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
                <!-- Header con Gradiente Dinámico -->
                @switch($figura)
                @case('Circulo')
                <div class="card-header p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none;">
                    <h3 class="text-white fw-bold mb-0">
                        <i class="bi bi-circle-fill me-2"></i>Resultados - {{ $figura }}
                    </h3>
                </div>
                @break
                @case('Rectangulo')
                <div class="card-header p-4" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border: none;">
                    <h3 class="text-white fw-bold mb-0">
                        <i class="bi bi-square-fill me-2"></i>Resultados - {{ $figura }}
                    </h3>
                </div>
                @break
                @case('Pentagono')
                <div class="card-header p-4" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); border: none;">
                    <h3 class="text-white fw-bold mb-0">
                        <i class="bi bi-pentagon-fill me-2"></i>Resultados - {{ $figura }}
                    </h3>
                </div>
                @break
                @endswitch

                <!-- Body -->
                <div class="card-body p-5">
                    <!-- Sección Imagen -->
                    <div class="text-center mb-5">
                        <figure class="figure">
                            @switch($figura)
                            @case('Circulo')
                            <img src="/imgs/Circulo.jpg" class="figure-img img-fluid rounded" alt="Círculo" style="max-width: 280px; box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);">
                            <figcaption class="figure-caption text-muted fs-5 mt-3">Círculo</figcaption>
                            @break
                            @case('Rectangulo')
                            <img src="/imgs/Rectangulo.jpg" class="figure-img img-fluid rounded" alt="Rectángulo" style="max-width: 280px; box-shadow: 0 10px 30px rgba(79, 172, 254, 0.2);">
                            <figcaption class="figure-caption text-muted fs-5 mt-3">Rectángulo</figcaption>
                            @break
                            @case('Pentagono')
                            <img src="/imgs/Pentagono.jpg" class="figure-img img-fluid rounded" alt="Pentágono" style="max-width: 280px; box-shadow: 0 10px 30px rgba(67, 233, 123, 0.2);">
                            <figcaption class="figure-caption text-muted fs-5 mt-3">Pentágono</figcaption>
                            @break
                            @endswitch
                        </figure>
                    </div>

                    <!-- Sección Dimensiones -->
                    <div class="row g-3 mb-4">
                        @switch($figura)
                        @case('Circulo')
                        <div class="col-12">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body text-center">
                                    <p class="text-muted mb-2 small">RADIO</p>
                                    <p class="fs-3 fw-bold text-primary mb-0">{{ $dimension1 }} u</p>
                                </div>
                            </div>
                        </div>
                        @break
                        @case('Rectangulo')
                        <div class="col-md-6">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body text-center">
                                    <p class="text-muted mb-2 small">BASE</p>
                                    <p class="fs-3 fw-bold text-primary mb-0">{{ $dimension1 }} u</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body text-center">
                                    <p class="text-muted mb-2 small">ALTURA</p>
                                    <p class="fs-3 fw-bold text-primary mb-0">{{ $dimension2 }} u</p>
                                </div>
                            </div>
                        </div>
                        @break
                        @case('Pentagono')
                        <div class="col-md-6">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body text-center">
                                    <p class="text-muted mb-2 small">LADO</p>
                                    <p class="fs-3 fw-bold text-primary mb-0">{{ $dimension1 }} u</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light border-0 h-100">
                                <div class="card-body text-center">
                                    <p class="text-muted mb-2 small">APOTEMA</p>
                                    <p class="fs-3 fw-bold text-primary mb-0">{{ $dimension2 }} u</p>
                                </div>
                            </div>
                        </div>
                        @break
                        @endswitch
                    </div>

                    <hr class="my-4">

                    <!-- Sección Resultados -->
                    <div class="row g-3 mb-5">
                        <div class="col-md-6">
                            <div class="card border-0 bg-gradient" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px;">
                                <div class="card-body text-center text-white">
                                    <p class="mb-2 small fw-semibold">ÁREA</p>
                                    <p class="fs-2 fw-bold mb-0">{{ $area }} u²</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 bg-gradient" style="background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%); border-radius: 15px;">
                                <div class="card-body text-center text-white">
                                    <p class="mb-2 small fw-semibold">PERÍMETRO</p>
                                    <p class="fs-2 fw-bold mb-0">{{ $perimeter }} u</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Alert -->
                    <div class="mb-4">
                        <x-alert type="success" :message="'✓ Cálculo realizado con éxito.'" />
                    </div>

                    <!-- Botón -->
                    <div class="d-grid gap-2">
                        <x-btn type="button" route="/Practica2" class="danger">
                            <i class="bi bi-arrow-left me-2"></i>Volver a Práctica 2
                        </x-btn>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection