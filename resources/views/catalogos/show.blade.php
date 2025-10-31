@extends('layouts.app')

@section('content')
<h2>Procesos del Catálogo {{ $id }}</h2>

<table border="1" cellpadding="10">
    <tr><th>PID</th><th>Nombre</th><th>Usuario</th><th>CPU</th><th>Memoria</th></tr>
    @foreach ($procesos as $p)
        <tr>
            <td>{{ $p['pid'] }}</td>
            <td>{{ $p['nombre'] }}</td>
            <td>{{ $p['usuario'] }}</td>
            <td>{{ $p['cpu'] }}%</td>
            <td>{{ $p['memoria'] }}%</td>
        </tr>
    @endforeach
</table>

<a href="{{ route('simular', $id) }}">Simular Round Robin</a>
@endsection
