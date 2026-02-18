<div class="card mb-3" style="max-width: 700px;" onclick="location.href='{{$route}}'" style="cursor: pointer;">
    <div class="row g-0">
        <div class="col-md-4">
            <img src="{{ asset($img) }}" class="img-fluid rounded-start" alt="{{ $alt }}">

        </div>
        <div class="col-md-8">
            <div class="card-body">
                <h5 class="card-title">{{$practica}}</h5>
                <p class="card-text">{{$nombre}}</p>
                <p class="card-text"><small class="text-body-secondary">
                        {{ $slot }}
                    </small>
                </p>
            </div>
        </div>
    </div>
</div>