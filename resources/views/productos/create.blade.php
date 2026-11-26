<x-app-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h4 class="mb-0 fw-bold">Nuevo Producto</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('productos.store') }}" method="POST">
                            @csrf
                            
                            <div class="row">
                                {{-- Nombre --}}
                                <div class="col-md-8 mb-3">
                                    <label class="form-label fw-bold">Nombre del Producto</label>
                                    <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" required>
                                    @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                {{-- Categoría (El Select) --}}
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Categoría</label>
                                    <select name="categoria_id" class="form-select @error('categoria_id') is-invalid @enderror" required>
                                        <option value="">Elegir...</option>
                                        @foreach($categorias as $categoria)
                                            <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                                {{ $categoria->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('categoria_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="row">
                                {{-- Precio Compra --}}
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Precio Compra ($)</label>
                                    <input type="number" name="precio_compra" class="form-control @error('precio_compra') is-invalid @enderror" value="{{ old('precio_compra') }}" required min="0">
                                    @error('precio_compra') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                {{-- Precio Venta --}}
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Precio Venta ($)</label>
                                    <input type="number" name="precio_venta" class="form-control @error('precio_venta') is-invalid @enderror" value="{{ old('precio_venta') }}" required min="0">
                                    @error('precio_venta') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                {{-- Stock --}}
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">Stock Inicial</label>
                                    <input type="number" step="0.001" name="stock_actual" class="form-control @error('stock_actual') is-invalid @enderror" value="{{ old('stock_actual', 0) }}" required>
                                    @error('stock_actual') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            {{-- Unidad --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">Unidad de Venta</label>
                                <select name="unidad" class="form-select @error('unidad') is-invalid @enderror" required>
                                    <option value="">Seleccione...</option>
                                    <option value="kg" {{ old('unidad') == 'kg' ? 'selected' : '' }}>Kilogramo (kg)</option>
                                    <option value="unidad" {{ old('unidad') == 'unidad' ? 'selected' : '' }}>Unidad</option>
                                </select>
                                @error('unidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Guardar Producto</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>