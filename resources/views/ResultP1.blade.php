@extends('Layouts.Layout')
@section('title', 'Resultado Práctica 1')
@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg border-0" style="border-radius: 20px; overflow: hidden;">
                <!-- Header con gradiente rojo -->
                <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <h2 class="mb-0 fw-bold">
                        <i class="bi bi-calculator-fill"></i> Tabla del {{ $number }}
                    </h2>
                    <p class="mb-0 mt-2">Resultados Calculados</p>
                </div>

                <div class="card-body p-0" style="background: white;">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0 text-center align-middle">
                            <thead class="bg-light text-secondary">
                                <tr>
                                    <th class="py-3 text-uppercase small fw-bold">Operación</th>
                                    <th class="py-3 text-uppercase small fw-bold">Resultado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($results as $index => $result)
                                <tr style="transition: background-color 0.2s;">
                                    <td class="py-3 fs-5 fw-semibold text-secondary">
                                        {{ $number }} <i class="bi bi-x small"></i> {{ $index + 1 }}
                                    </td>
                                    <td class="py-3 fs-4 fw-bold" style="color: #f5576c;">
                                        {{ $result }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer bg-light p-4 text-center border-top-0">
                    <div class="alert alert-success d-flex align-items-center justify-content-center mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <span class="fw-semibold">Cálculo completado exitosamente</span>
                    </div>

                    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                        <a href="/Practica1" class="btn btn-outline-danger btn-lg px-4 shadow-sm" style="border-width: 2px;">
                            <i class="bi bi-arrow-repeat"></i> Calcular Otro
                        </a>
                        <a href="/" class="btn btn-outline-secondary btn-lg px-4 shadow-sm" style="border-width: 2px;">
                            <i class="bi bi-house"></i> Inicio
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection