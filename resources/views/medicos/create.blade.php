@extends('adminlte::page')

@section('title', 'Registrar Médico')

@section('content_header')
    <h1><b>Registrar Médico</b></h1>
@stop

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Datos del Médico</h3>
    </div>

    <form action="{{ route('admin.medicos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="card-body">

            <div class="row">
                <div class="col-md-6">
                    <label>Nombres</label>
                    <input type="text" name="nombres" class="form-control" placeholder="Ingrese nombres" required>
                </div>

                <div class="col-md-6">
                    <label>Apellidos</label>
                    <input type="text" name="apellidos" class="form-control" placeholder="Ingrese apellidos" required>
                </div>
            </div>

            <br>

            <div class="row">
                <div class="col-md-6">
                    <label>Especialidad</label>
                    <select name="especialidad" class="form-control" required>
                        <option value="">Seleccione especialidad</option>
                        <option>Cardiología</option>
                        <option>Pediatría</option>
                        <option>Neurología</option>
                        <option>General</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" class="form-control" placeholder="Ingrese teléfono">
                </div>
            </div>

            <br>

            <div class="row">
                <div class="col-md-6">
                    <label>Foto</label>
                    <input type="file" name="foto" class="form-control" accept="image/*" onchange="mostrarImagen(event)">
                </div>

                <div class="col-md-6 text-center">
                    <label>Vista previa</label><br>
                    <img id="preview" src="https://via.placeholder.com/150" 
                        style="width:120px; height:120px; border-radius:50%; object-fit:cover; border:2px solid #ccc;">
                </div>
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Guardar
            </button>

            <a href="{{ route('admin.medicos.index') }}" class="btn btn-secondary">
                Cancelar
            </a>
        </div>

    </form>
</div>

<script>
const mostrarImagen = e => {
    const preview = document.getElementById('preview');
    preview.src = URL.createObjectURL(e.target.files[0]);
}
</script>

@stop