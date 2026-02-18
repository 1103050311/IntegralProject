<h2 class="mb-4">Área y perímetro de un {{ $figura }}</h2>
        @csrf
<div>
    @switch($figura)
        @case('Rectangulo')
            @php
                $dim1 = 'base';
                $dim2 = 'altura';
            @endphp
<form action="/Practica2/{{ $figura }}/{{ $dim1 }}/{{ $dim2 }}" method="GET">
            <legend>Ingresa el valor de la base:</legend>
            <div class="mb-3">
                <input type="number" id="{{ $dim1 }}" name="{{ $dim1 }}" class="form-control" placeholder="Número" required>
            </div>
            <legend>Ingresa el valor de la altura:</legend>
            <div class="mb-3">
                <input type="number" id="{{ $dim2 }}" name="{{ $dim2 }}" class="form-control" placeholder="Número" required>
            </div>
            <x-btn type="submit" route="" class="success">Calcular</x-btn>
        </form>
            @break
        @case('Pentagono')
            @php
                $dim1 = 'lado';
                $dim2 = 'apotema';
            @endphp
            <form action="/Practica2/{{ $figura }}/{lado}/{apotema}" method="GET">
            <legend>Ingresa el valor de los lados:</legend>
            <div class="mb-3">
                <input type="number" id="{{ $dim1 }}" name="{{ $dim1}}" class="form-control" placeholder="Numero" required>
            </div>
            <legend>Ingresa el valor del Apotema:</legend>
            <div class="mb-3">
                <input type="number" id="{{ $dim2 }}" name="{{ $dim2 }}" class="form-control" placeholder="Numero" required>
            </div>
            <x-btn type="submit" route="" class="success">Calcular</x-btn>
        </form>
            @break
        @case('Circulo')
            @php
                $dim1 = 'radio';
                $dim2 = ' ';
            @endphp
            <form action="/Practica2/{{ $figura }}/{radio}" method="GET">
                <legend>Ingresa el valor del radio:</legend>
                <div class="mb-3">
                    <input type="number" id="{{ $dim1 }}" name="{{ $dim1}}" class="form-control" placeholder="Numero" required>
                </div>
                <x-btn type="submit" route="" class="success">Calcular</x-btn>
            </form>
            @break
        @default
    @endswitch
    
    <x-btn type="button" route="/Practica2" class="danger">Volver</x-btn>
</div>