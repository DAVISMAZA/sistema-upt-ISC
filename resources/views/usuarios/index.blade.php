@extends('layouts.app')
@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <h1 class="h4 mb-0">Lista de Usuarios</h1>
        <a href="{{ route('usuarios.create') }}" class="btn btn-light btn-sm">Nuevo Usuario</a>
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->id }}</td>
                    <td>{{ $usuario->nombre }}</td>
                    <td>{{ $usuario->email }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection