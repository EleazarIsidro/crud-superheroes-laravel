@extends('layout')

@section('content')
<div class="card shadow-sm mt-4 mx-auto" style="max-width: 600px;">
    <div class="card-header bg-info text-white">
        <h5>Detalles del Superhéroe</h5>
    </div>
    <div class="card-body text-center">
        <img src="{{ $superhero->photo_url }}" class="img-fluid rounded mb-3 shadow" alt="Foto" style="max-height: 300px;">
        <h3 class="card-title">{{ $superhero->known_name }}</h3>
        <p class="card-text text-muted">Nombre Real: {{ $superhero->real_name }}</p>
        <hr>
        <p class="card-text text-start"><strong>Información Adicional:</strong><br>
            {{ $superhero->additional_info ?? 'Sin información registrada.' }}
        </p>
    </div>
    <div class="card-footer text-center">
        <a class="btn btn-secondary" href="{{ route('superheroes.index') }}">Volver a la lista</a>
    </div>
</div>
@endsection
