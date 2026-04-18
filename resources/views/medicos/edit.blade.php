@extends('adminlte::page')

@section('content')
<h1>Editar Médico</h1>

<form action="{{ route('admin.medicos.update', $medico->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <input type="text" name="nombres" value="{{ $medico->nombres }}" class="form-control mb-2">
    <input type="text" name="apellidos" value="{{ $medico->apellidos }}" class="form-control mb-2">

    <select name="especialidad" class="form-control mb-2">
        <option {{ $medico->especialidad == 'Cardiología' ? 'selected' : '' }}>Cardiología</option>
        <option {{ $medico->especialidad == 'Pediatría' ? 'selected' : '' }}>Pediatría</option>
        <option {{ $medico->especialidad == 'General' ? 'selected' : '' }}>General</option>
    </select>

    <input type="text" name="telefono" value="{{ $medico->telefono }}" class="form-control mb-2">

    <button class="btn btn-primary">Actualizar</button>
</form>
@endsection