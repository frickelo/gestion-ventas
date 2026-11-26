<x-app-layout>
    <div class="container-fluid py-4">
        <div class="row">
            <!-- COLUMNA IZQUIERDA: PRODUCTOS -->
            <div class="col-md-7 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h4 class="mb-0 fw-bold"><i class="bi bi-shop"></i> Productos Disponibles</h4>
                    </div>
                    <div class="card-body">
                        <!-- Buscador -->
                        <input type="text" id="buscador" class="form-control mb-3" placeholder="Buscar producto por nombre...">
                        
                        <div class="table-responsive" style="max-height: 60vh; overflow-y: auto;">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Producto</th>
                                        <th>Precio</th>
                                        <th>Stock</th>
                                        <th class="text-end">Acción</th>
                                    </tr>
                                </thead>
                                <tbody id="tabla-productos">
                                    @foreach($productos as $producto)
                                        <tr class="fila-producto" data-nombre="{{ strtolower($producto->nombre) }}">
                                            <td>{{ $producto->nombre }}</td>
                                            <td>${{ number_format($producto->precio_venta, 0, ',', '.') }}</td>
                                            <td>
                                                <span class="{{ $producto->stock_actual <= 0 ? 'text-danger fw-bold' : 'text-success' }}">
                                                    {{ $producto->stock_actual }} {{ $producto->unidad }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <button type="button" class="btn btn-sm btn-primary btn-agregar" 
                                                        data-id="{{ $producto->id }}" 
                                                        data-nombre="{{ $producto->nombre }}" 
                                                        data-precio="{{ $producto->precio_venta }}"
                                                        data-unidad="{{ $producto->unidad }}">
                                                    <i class="bi bi-plus-circle"></i> Agregar
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- COLUMNA DERECHA: CARRITO -->
            <div class="col-md-5 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0 fw-bold"><i class="bi bi-cart3"></i> Carrito de Venta</h4>
                    </div>
                    <div class="card-body d-flex flex-column">
                        
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <form action="{{ route('ventas.store') }}" method="POST" id="form-venta" class="d-flex flex-column h-100">
                            @csrf
                            
                            <div class="table-responsive mb-3" style="flex-grow: 1; max-height: 40vh; overflow-y: auto;">
                                <table class="table table-sm align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Producto</th>
                                            <th>Cant.</th>
                                            <th>Subtotal</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody id="carrito-body">
                                        <tr id="carrito-vacio">
                                            <td colspan="4" class="text-center text-muted py-4">El carrito está vacío.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Total -->
                            <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-light rounded">
                                <h5 class="mb-0 fw-bold">TOTAL:</h5>
                                <h3 class="mb-0 text-success fw-bold" id="total-text">$0</h3>
                            </div>

                            <!-- Tipo de Pago -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tipo de Pago</label>
                                <select name="tipo_pago" id="tipo_pago" class="form-select" required>
                                    <option value="efectivo">Efectivo</option>
                                    <option value="transferencia">Transferencia</option>
                                </select>
                            </div>

                            <!-- Monto Recibido y Vuelto -->
                            <div id="seccion-efectivo">
                                <div class="row mb-3">
                                    <div class="col-6">
                                        <label class="form-label fw-bold">Monto Recibido</label>
                                        <input type="number" step="0.01" name="monto_recibido" id="monto_recibido" class="form-control" min="0" value="0">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-bold">Vuelto</label>
                                        <input type="text" id="vuelto_text" class="form-control" value="$0" readonly>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg w-100 fw-bold" id="btn-confirmar" disabled>
                                <i class="bi bi-check-circle"></i> CONFIRMAR VENTA
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- JAVASCRIPT                                 -->
    <!-- ========================================== -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Variables globales
            let carrito = [];
            const carritoBody = document.getElementById('carrito-body');
            const carritoVacio = document.getElementById('carrito-vacio');
            const totalText = document.getElementById('total-text');
            const btnConfirmar = document.getElementById('btn-confirmar');
            const inputMonto = document.getElementById('monto_recibido');
            const inputVuelto = document.getElementById('vuelto_text');
            const selectPago = document.getElementById('tipo_pago');
            const seccionEfectivo = document.getElementById('seccion-efectivo');

            // 1. LÓGICA DEL BUSCADOR
            document.getElementById('buscador').addEventListener('keyup', function() {
                let filtro = this.value.toLowerCase();
                let filas = document.querySelectorAll('.fila-producto');
                
                filas.forEach(fila => {
                    let nombre = fila.getAttribute('data-nombre');
                    if (nombre.includes(filtro)) {
                        fila.style.display = '';
                    } else {
                        fila.style.display = 'none';
                    }
                });
            });

            // 2. AGREGAR PRODUCTO AL CARRITO
            document.querySelectorAll('.btn-agregar').forEach(boton => {
                boton.addEventListener('click', function() {
                    let id = this.getAttribute('data-id');
                    let nombre = this.getAttribute('data-nombre');
                    let precio = parseFloat(this.getAttribute('data-precio'));
                    let unidad = this.getAttribute('data-unidad');

                    // Si ya está en el carrito, sumamos cantidad
                    let itemExistente = carrito.find(item => item.id === id);
                    if (itemExistente) {
                        itemExistente.cantidad += 1;
                    } else {
                        carrito.push({
                            id: id,
                            nombre: nombre,
                            precio: precio,
                            cantidad: 1,
                            unidad: unidad
                        });
                    }
                    renderizarCarrito();
                });
            });

            // 3. RENDERIZAR EL CARRITO EN PANTALLA
            function renderizarCarrito() {
                carritoBody.innerHTML = '';
                let total = 0;

                if (carrito.length === 0) {
                    carritoBody.innerHTML = '<tr><td colspan="4" class="text-center text-muted py-4">El carrito está vacío.</td></tr>';
                } else {
                    carrito.forEach((item, index) => {
                        let subtotal = item.precio * item.cantidad;
                        total += subtotal;

                        let fila = document.createElement('tr');
                        fila.innerHTML = `
                            <td>
                                ${item.nombre}
                                <input type="hidden" name="carrito[${index}][id]" value="${item.id}">
                                <input type="hidden" name="carrito[${index}][cantidad]" value="${item.cantidad}">
                            </td>
                            <td>
                                <input type="number" class="form-control form-control-sm" style="width: 80px;" 
                                       value="${item.cantidad}" min="0.001" step="0.001" 
                                       onchange="actualizarCantidad(${index}, this.value)">
                            </td>
                            <td>$${subtotal.toFixed(2)}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-danger" onclick="eliminarDelCarrito(${index})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        `;
                        carritoBody.appendChild(fila);
                    });
                }

                // Actualizar Total
                totalText.innerText = '$' + total.toFixed(2);
                btnConfirmar.disabled = carrito.length === 0;
                calcularVuelto(total);
            }

            // 4. ACTUALIZAR CANTIDAD (DESDE EL INPUT)
            window.actualizarCantidad = function(index, cantidad) {
                cantidad = parseFloat(cantidad);
                if (isNaN(cantidad) || cantidad <= 0) {
                    eliminarDelCarrito(index);
                    return;
                }
                carrito[index].cantidad = cantidad;
                renderizarCarrito();
            };

            // 5. ELIMINAR DEL CARRITO
            window.eliminarDelCarrito = function(index) {
                carrito.splice(index, 1);
                renderizarCarrito();
            };

            // 6. CALCULAR VUELTO
            function calcularVuelto(total) {
                if (selectPago.value === 'efectivo') {
                    let recibido = parseFloat(inputMonto.value) || 0;
                    let vuelto = recibido - total;
                    inputVuelto.value = '$' + (vuelto > 0 ? vuelto.toFixed(2) : '0.00');
                } else {
                    inputVuelto.value = 'N/A (Transferencia)';
                }
            }

            // 7. EVENTOS DE PAGO
            inputMonto.addEventListener('input', function() {
                let total = parseFloat(totalText.innerText.replace('$', '')) || 0;
                calcularVuelto(total);
            });

            selectPago.addEventListener('change', function() {
                if (this.value === 'transferencia') {
                    seccionEfectivo.style.display = 'none';
                    inputMonto.value = 0;
                } else {
                    seccionEfectivo.style.display = 'block';
                }
                let total = parseFloat(totalText.innerText.replace('$', '')) || 0;
                calcularVuelto(total);
            });

            // 8. INICIALIZAR
            renderizarCarrito();
        });
    </script>
</x-app-layout>