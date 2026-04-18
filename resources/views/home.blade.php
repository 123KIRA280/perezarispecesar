
@extends('adminlte::page')

@section('title', 'Inicio')

@section('content')
<div class="container">
    <h1>Bienvenido al sistema Hospital</h1>

    <a href="{{ route('admin.medicos.index') }}" class="btn btn-primary">
        Ir a Médicos
    </a>
</div>
@endsection