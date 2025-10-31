<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SimuladorController extends Controller
{
public function simular(Request $request, $id)
{
    $th = (int) $request->query('th', 10);
    $quantum = (int) $request->query('quantum', 3);
    $apiBase = env('API_DESKTOP_URL', 'http://localhost:9090');

    $response = Http::get("{$apiBase}/api/catalogos/{$id}/procesos");
    if (!$response->ok()) {
        return back()->with('error', 'No se pudo obtener los procesos.');
    }

    $procesos = $response->json();
    if (empty($procesos)) {
        return view('simulador.resultado', ['mensaje' => 'No hay procesos.']);
    }

    // Normalizamos los procesos
    $cola = [];
    foreach ($procesos as $p) {
        $cola[] = [
            'nombre' => $p['nombre'] ?? 'Proceso_' . rand(1000, 9999),
            'pid' => $p['pid'] ?? '-',
            'tiempo_rafaga' => (int)($p['tiempo_rafaga'] ?? 0),
            'remaining' => (int)($p['remaining_rafaga'] ?? ($p['tiempo_rafaga'] ?? 0)),
            'estado' => 'Listo',
        ];
    }

    // Variables
    $quantum_ms = $quantum * $th;
    $tiempo = 0;
    $historial = [];
    $listos = $cola;
    $ejecucion = [];
    $espera = [];
    $terminado = [];

    // Simulación paso a paso (Round Robin)
    while (!empty($cola)) {
        $proceso = array_shift($cola);

        if ($proceso['remaining'] <= 0) {
            $proceso['estado'] = 'Terminado';
            $terminado[] = $proceso;
            continue;
        }

        $proceso['estado'] = 'Ejecución';
        $ejecucion[] = $proceso;

        $ejecucionTiempo = min($proceso['remaining'], $quantum_ms);
        $tiempo += $ejecucionTiempo;
        $proceso['remaining'] -= $ejecucionTiempo;

        if ($proceso['remaining'] > 0) {
            $proceso['estado'] = 'Espera';
            $espera[] = $proceso;
            $cola[] = $proceso;
        } else {
            $proceso['estado'] = 'Terminado';
            $terminado[] = $proceso;
        }

        $historial[] = [
            'nombre' => $proceso['nombre'],
            'pid' => $proceso['pid'],
            'tiempo_rafaga' => $proceso['tiempo_rafaga'],
            'restante' => $proceso['remaining'],
            'estado' => $proceso['estado'],
            'tiempo_total' => $tiempo,
        ];
    }

    // Si es AJAX → devolvemos JSON para que el JS actualice las tablas
    if ($request->ajax()) {
        return response()->json([
            'historial' => $historial,
            'listos' => $listos,
            'ejecucion' => $ejecucion,
            'espera' => $espera,
            'terminado' => $terminado,
        ]);
    }

    // Si no es AJAX → vista inicial
    return view('simulador.resultado', [
        'id' => $id,
        'quantum' => $quantum,
        'th' => $th,
        'listos' => $listos,
        'ejecucion' => [],
        'espera' => [],
        'terminado' => [],
        'historial' => $historial,
    ]);
}

public function runSimulacion(Request $request, $id)
{
    $th = (int) $request->query('th', 10);
    $quantum = (int) $request->query('quantum', 3);
    $apiBase = env('API_DESKTOP_URL', 'http://localhost:9090');

    $response = Http::get("{$apiBase}/api/catalogos/{$id}/procesos");
    if (!$response->ok()) {
        return response()->json(['error' => 'No se pudo obtener los procesos.']);
    }

    $procesos = $response->json();
    $cola = [];
    foreach ($procesos as $p) {
        $cola[] = [
            'nombre' => $p['nombre'] ?? 'Proceso_' . rand(1000, 9999),
            'remaining' => (int)($p['remaining_rafaga'] ?? ($p['tiempo_rafaga'] ?? 0)),
            'estado' => 'Listo',
        ];
    }

    $quantum_ms = $quantum * $th;
    $tiempo = 0;
    $historial = [];

    // Simulación Round Robin
    while (!empty($cola)) {
        $proceso = array_shift($cola);
        if ($proceso['remaining'] <= 0) {
            $proceso['estado'] = 'Terminado';
            $historial[] = $proceso;
            continue;
        }

        $proceso['estado'] = 'Ejecución';
        $ejecucion = min($proceso['remaining'], $quantum_ms);
        $tiempo += $ejecucion;
        $proceso['remaining'] -= $ejecucion;

        if ($proceso['remaining'] > 0) {
            $proceso['estado'] = 'Espera';
            $cola[] = $proceso;
        } else {
            $proceso['estado'] = 'Terminado';
        }

        $historial[] = [
            'nombre' => $proceso['nombre'],
            'ejecutado' => $ejecucion,
            'restante' => $proceso['remaining'],
            'tiempo_total' => $tiempo,
            'estado' => $proceso['estado'],
        ];
    }

    return response()->json(['historial' => $historial]);
}


    }

