<x-app-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0 fw-bold">Ticket de Venta #{{ $venta->id }}</h4>
                        <a href="{{ route('ventas.historial') }}" class="btn btn-sm btn-secondary">Volver al Historial</a>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-6">
                                <p class="mb-1"><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($venta->fecha)->format('d/m/Y') }}</p>
                                <p class="mb-1"><strong>Hora:</strong> {{ $venta->created_at->format('H:i:s') }}</p>
                                <p class="mb-0"><strong>Vendedor:</strong> {{ $venta->user->name }}</p>
                            </div>
                            <div class="col-6 text-end">
                                <p class="mb-1"><strong>Tipo Pago:</strong> {{ ucfirst($venta->tipo_pago) }}</p>
                                @if($venta->tipo_pago === 'efectivo')
                                    <p class="mb-1"><strong>Monto Recibido:</strong> ${{ number_format($venta->monto_recibido, 2, ',', '.') }}</p>
                                    <p class="mb-0"><strong>Vuelto:</strong> ${{ number_format($venta->vuelto, 2, ',', '.') }}</p>
                                @endif
                            </div>
                        </div>

                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Precio Unit.</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($venta->detalles as $detalle)
                                    <tr>
                                        <td>{{ $detalle->nombre_producto }}</td>
                                        <td>{{ $detalle->cantidad }} {{ $detalle->producto->unidad ?? '' }}</td>
                                        <td>${{ number_format($detalle->precio_unitario, 2, ',', '.') }}</td>
                                        <td class="text-end">${{ number_format($detalle->subtotal, 2, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">TOTAL:</td>
                                    <td class="text-end fw-bold text-success fs-5">${{ number_format($venta->total, 2, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>