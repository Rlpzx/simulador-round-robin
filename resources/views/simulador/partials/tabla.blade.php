@if (count($procesos) > 0)
    <table class="table table-bordered mt-2">
        <thead class="table-primary">
            <tr>
                <th>#</th>
                <th>Proceso</th>
                <th>PID</th>
                <th>Tiempo ráfaga (ms)</th>
                <th>Restante (ms)</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($procesos as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p['nombre'] ?? '-' }}</td>
                    <td>{{ $p['pid'] ?? '-' }}</td>
                    <td>{{ $p['tiempo_rafaga'] ?? '-' }}</td>
                    <td>{{ $p['restante'] ?? $p['remaining'] ?? 0 }}</td>
                    <td>{{ $p['estado'] ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p class="text-muted">Sin procesos</p>
@endif
