@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>🎛️ Simulador Round Robin</h2>
    <h4 style="color:blue;">Listos</h4>
@include('simulador.partials.tabla', ['procesos' => $listos])

<h4 style="color:green;">Ejecución</h4>
@include('simulador.partials.tabla', ['procesos' => $ejecucion])

<h4 style="color:orange;">Espera</h4>
@include('simulador.partials.tabla', ['procesos' => $espera])

<h4 style="color:red;">Terminado</h4>
@include('simulador.partials.tabla', ['procesos' => $terminado])
</div>

@endsection
