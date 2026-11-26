<x-app-layout>
    <div class="container py-5">
        <h2 class="h4 fw-bold mb-4">Panel de Control</h2>

        <div class="row mb-4">
            <!-- Tarjeta Ventas del Día -->
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm border-0 bg-success text-white h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-1">Ventas de Hoy</h5>
                            <h2 class="mb-0">${{ number_format($ventasHoy, 2, ',', '.') }}</h2>
                        </div>
                        <i class="bi bi-cash-stack fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>

            <!-- Tarjeta Ganancia del Día -->
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm border-0 bg-primary text-white h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-1">Ganancia de Hoy</h5>
                            <h2 class="mb-0">${{ number_format($gananciaHoy, 2, ',', '.') }}</h2>
                        </div>
                        <i class="bi bi-graph-up-arrow fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Tabla Top Productos -->
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-trophy"></i> Top 5 Productos más Vendidos</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Producto</th>
                                    <th class="text-end">Cantidad Vendida</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topProductos as $index => $prod)
                                    <tr>
                                        <td class="fw-bold text-muted">#{{ $index + 1 }}</td>
                                        <td>{{ $prod->nombre_producto }}</td>
                                        <td class="text-end fw-bold">{{ $prod->total_vendido }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Aún no hay ventas registradas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>