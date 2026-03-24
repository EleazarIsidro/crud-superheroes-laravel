@extends('layout')

@section('content')
<div class="card shadow-sm mt-4">
    <div class="card-header bg-primary text-white">
        <h5>Añadir Nuevo Superhéroe</h5>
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

        <form action="{{ route('superheroes.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nombre Real:</label>
                <input type="text" name="real_name" class="form-control" placeholder="Ej. Bruce Wayne">
            </div>
            <div class="mb-3">
                <label class="form-label">Alias (Nombre de Héroe):</label>
                <input type="text" name="known_name" class="form-control" placeholder="Ej. Batman">
            </div>
            <div class="mb-3">
                <label class="form-label">URL de la Foto:</label>
                <input type="text" name="photo_url" class="form-control" placeholder="https://ejemplo.com/foto.jpg">
            </div>
            <div class="mb-3">
                <label class="form-label">Información Adicional:</label>
                <textarea class="form-control" name="additional_info" rows="3" placeholder="Poderes, debilidades, ciudad..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Guardar</button>
            <a class="btn btn-secondary" href="{{ route('superheroes.index') }}">Cancelar</a>
        </form>
    </div>
</div>
@endsection
