@extends('adminlte::page')

@section('content')
<h1>Lista de Médicos</h1>

<a href="{{ route('admin.medicos.create') }}" class="btn btn-success">Nuevo</a>

<table class="table mt-3">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Especialidad</th>
        <th>Foto</th>
        <th>Acciones</th>
    </tr>

    @foreach($medicos as $m)
    <tr>
        <td>{{ $m->id }}</td>
        <td>{{ $m->nombres }} {{ $m->apellidos }}</td>
        <td>{{ $m->especialidad }}</td>

        <td>
            @if($m->foto)
                <img src="{{ asset('storage/'.$m->foto) }}" width="70" style="border-radius: 10px;">
            @else
                <span class="text-muted">Sin foto</span>
            @endif
        </td>

        <td>
            <a href="{{ route('admin.medicos.edit', $m->id) }}" class="btn btn-warning">Editar</a>

            <form action="{{ route('admin.medicos.destroy', $m->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection