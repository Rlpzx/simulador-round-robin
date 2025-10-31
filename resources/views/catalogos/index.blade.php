@extends('layouts.app')

@section('content')
<h2>Catálogos de Procesos</h2>
<table border="1" cellpadding="10">
    <tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Acciones</th></tr>
    @foreach ($catalogos as $cat)
        <tr>
            <td>{{ $cat['id'] }}</td>
            <td>{{ $cat['nombre'] }}</td>
            <td>{{ $cat['descripcion'] }}</td>
            <td><a href="{{ route('catalogos.show', $cat['id']) }}">Ver procesos</a></td>
        </tr>
    @endforeach
</table>
@endsection
