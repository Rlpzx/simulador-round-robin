<?php



use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\SimuladorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogoController::class, 'index'])->name('catalogos.index');
Route::get('/catalogos/{id}', [CatalogoController::class, 'show'])->name('catalogos.show');

Route::get('/simular/{id}', [SimuladorController::class, 'simular'])->name('simular');
Route::get('/simular/{id}/run', [App\Http\Controllers\SimuladorController::class, 'runSimulacion'])->name('simulador.run');


