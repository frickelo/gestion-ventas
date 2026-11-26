<x-app-layout>
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 fw-bold">Historial de Ventas</h2>
            <a href="{{ route('ventas.create') }}" class="btn btn-success">
                <i class="bi bi-cart-plus"></i> Nueva Venta
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Nº Venta</th>
                                <th>Fecha</th>
                                @if(auth()->user()->esAdmin())
                                    <th>Vendedor</th>
                                @endif
                                <th>Tipo Pago</th>
                                <th>Total</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ventas as $venta)
                                <tr>
                                    <td>#{{ $venta->id }}</td>
                                    <td>{{ \Carbon\Carbon::parse($venta->fecha)->format('d/m/Y') }} {{ $venta->created_at->format('H:i') }}</td>
                                    @if(auth()->user()->esAdmin())
                                        <td>{{ $venta->user->name }}</td>
                                    @endif
                                    <td>
                                        <span class="badge {{ $venta->tipo_pago === 'efectivo' ? 'bg-success' : 'bg-info text-dark' }}">
                                            {{ ucfirst($venta->tipo_pago) }}
                                        </span>
                                    </td>
                                    <td class="fw-bold">${{ number_format($venta->total, 2, ',', '.') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('ventas.ticket', $venta) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-receipt"></i> Ver Ticket
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->esAdmin() ? 6 : 5 }}" class="text-center text-muted py-4">
                                        No hay ventas registradas aún.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>