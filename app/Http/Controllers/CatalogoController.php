<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CatalogoController extends Controller
{
    private function apiBase(): string
    {
        // usa la URL del .env si existe, si no fallback al localhost:9090
        return config('services.desktop_api.url', env('API_DESKTOP_URL', 'http://localhost:9090'));
    }

    public function index()
    {
        $url = $this->apiBase() . '/api/catalogos';
        try {
            // tiempo de espera y reintentos
            $response = Http::acceptJson()
                            ->timeout(5)           // 5 segundos de timeout
                            ->retry(2, 100)        // 2 reintentos con 100ms entre ellos
                            ->get($url);

            if ($response->successful()) {
                $catalogos = $response->json();
            } else {
                Log::warning("CatalogoController@index: respuesta no ok de API desktop", [
                    'url' => $url,
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                // fallback a arreglo vacío
                $catalogos = [];
                session()->flash('error', 'No fue posible obtener catálogos (API escritorio respondió con error).');
            }
        } catch (\Throwable $e) {
            // captura errores de conexión, timeouts, DNS, etc.
            Log::error("CatalogoController@index: error conectando a API desktop: " . $e->getMessage(), [
                'url' => $url,
            ]);
            $catalogos = [];
            session()->flash('error', 'Error al conectar con el servicio de escritorio: ' . $e->getMessage());
        }

        return view('catalogos.index', compact('catalogos'));
    }

    public function show($id)
    {
        $url = $this->apiBase() . "/api/catalogos/{$id}/procesos";
        try {
            $response = Http::acceptJson()
                            ->timeout(5)
                            ->retry(2, 100)
                            ->get($url);

            if ($response->successful()) {
                $procesos = $response->json();
            } else {
                Log::warning("CatalogoController@show: respuesta no ok", [
                    'url' => $url,
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                $procesos = [];
                session()->flash('error', 'No fue posible obtener procesos (API escritorio respondió con error).');
            }
        } catch (\Throwable $e) {
            Log::error("CatalogoController@show: error conectando a API desktop: " . $e->getMessage(), [
                'url' => $url,
            ]);
            $procesos = [];
            session()->flash('error', 'Error al conectar con el servicio de escritorio: ' . $e->getMessage());
        }

        return view('catalogos.show', compact('procesos', 'id'));
    }
}
