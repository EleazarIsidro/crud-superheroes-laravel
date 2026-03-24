@extends('layout')

@section('content')
<div class="card shadow-sm mt-4">
    <div class="card-header bg-warning text-dark">
        <h5>Editar Superhéroe: {{ $superhero->known_name }}</h5>
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>¡Opps!</strong> Hubo problemas con los datos ingresados.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('superheroes.update', $superhero->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nombre Real:</label>
                <input type="text" name="real_name" value="{{ $superhero->real_name }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Alias (Nombre de Héroe):</label>
                <input type="text" name="known_name" value="{{ $superhero->known_name }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">URL de la Foto:</label>
                <input type="text" name="photo_url" value="{{ $superhero->photo_url }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Información Adicional:</label>
                <textarea class="form-control" name="additional_info" rows="3">{{ $superhero->additional_info }}</textarea>
            </div>
            <button type="submit" class="btn btn-warning">Actualizar</button>
            <a class="btn btn-secondary" href="{{ route('superheroes.index') }}">Cancelar</a>
        </form>
    </div>
</div>
@endsection
