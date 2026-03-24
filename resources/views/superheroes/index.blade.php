@extends('layout')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h4>Lista de Superhéroes</h4>
        <a href="{{ route('superheroes.create') }}" class="btn btn-success">Registrar Nuevo</a>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">{{ $message }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Alias</th>
                        <th>Nombre Real</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($superheroes as $superhero)
                    <tr>
                        <td>{{ $superhero->id }}</td>
                        <td><img src="{{ $superhero->photo_url }}" width="50" class="rounded-circle" alt="Foto"></td>
                        <td><strong>{{ $superhero->known_name }}</strong></td>
                        <td>{{ $superhero->real_name }}</td>
                        <td>
                            <form action="{{ route('superheroes.destroy', $superhero->id) }}" method="POST">
                                <a class="btn btn-info btn-sm text-white" href="{{ route('superheroes.show', $superhero->id) }}">Ver</a>
                                <a class="btn btn-warning btn-sm text-white" href="{{ route('superheroes.edit', $superhero->id) }}">Editar</a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de eliminar este registro?')">Borrar</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
