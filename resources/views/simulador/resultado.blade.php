@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>🎛️ Simulador Round Robin</h2>
    <p><strong>Quantum:</strong> {{ $quantum }} unidades ({{ $quantum * $th }} ms)</p>
    <p><strong>TH:</strong> {{ $th }} ms</p>

    <div class="mb-3">
        <button id="btnIniciar" class="btn btn-success">▶️ Iniciar</button>
        <button id="btnPausar" class="btn btn-warning" disabled>⏸️ Pausar</button>
        <button id="btnReanudar" class="btn btn-info" disabled>🔁 Reanudar</button>
    </div>

    <div class="alert alert-info" id="estadoActual">🕓 Esperando inicio de simulación...</div>

    <h4 style="color:blue;">Listos</h4>
    @include('simulador.partials.tabla', ['procesos' => $listos])

    <h4 style="color:green;">Ejecución</h4>
    @include('simulador.partials.tabla', ['procesos' => $ejecucion])

    <h4 style="color:orange;">Espera</h4>
    @include('simulador.partials.tabla', ['procesos' => $espera])

    <h4 style="color:red;">Terminado</h4>
    @include('simulador.partials.tabla', ['procesos' => $terminado])
</div>

<script>
let historial = [];
let index = 0;
let intervalo = null;
let pausado = false;

const btnIniciar = document.getElementById('btnIniciar');
const btnPausar = document.getElementById('btnPausar');
const btnReanudar = document.getElementById('btnReanudar');
const estado = document.getElementById('estadoActual');

btnIniciar.addEventListener('click', async () => {
    btnIniciar.disabled = true;
    btnPausar.disabled = false;
    btnReanudar.disabled = true;

    estado.innerHTML = "🚀 Ejecutando simulación...";

    try {
        const res = await fetch(`{{ route('simulador.run', $id) }}?th={{ $th }}&quantum={{ $quantum }}`);
        const data = await res.json();

        if (!data.historial || data.historial.length === 0) {
            estado.innerHTML = "⚠️ No hay procesos para simular.";
            btnIniciar.disabled = false;
            return;
        }

        historial = data.historial;
        index = 0;
        mostrarPaso();
    } catch (err) {
        estado.innerHTML = "❌ Error al obtener los datos.";
        btnIniciar.disabled = false;
    }
});

function mostrarPaso() {
    if (index >= historial.length) {
        clearInterval(intervalo);
        estado.innerHTML = "✅ Todos los procesos han terminado";
        btnPausar.disabled = true;
        btnReanudar.disabled = true;
        return;
    }

    intervalo = setInterval(() => {
        if (pausado) return;

        if (index < historial.length) {
            const paso = historial[index];
            estado.innerHTML = `⚙️ Proceso: <strong>${paso.nombre}</strong> — Estado: ${paso.estado}`;
            index++;
        } else {
            clearInterval(intervalo);
            estado.innerHTML = "✅ Todos los procesos han terminado";
        }
    }, 1000);
}

btnPausar.addEventListener('click', () => {
    pausado = true;
    btnPausar.disabled = true;
    btnReanudar.disabled = false;
    estado.innerHTML = "⏸️ Simulación en pausa";
});

btnReanudar.addEventListener('click', () => {
    if (pausado) {
        pausado = false;
        btnPausar.disabled = false;
        btnReanudar.disabled = true;
        estado.innerHTML = "🔁 Reanudando simulación...";
    }
});
</script>


@endsection
