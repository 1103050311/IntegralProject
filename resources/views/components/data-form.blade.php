<div>
    <form action="{{ $action }}">
        @csrf
        {{ $slot }}
        <x-button />
    </form>
</div>