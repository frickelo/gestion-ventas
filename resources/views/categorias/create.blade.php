<x-app-layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h4 class="mb-0 fw-bold">Nueva Categoría</h4>
                    </div>
                    <div class="card-body">
                        {{-- El action apunta a la ruta 'store' de Laravel --}}
                        <form action="{{ route('categorias.store') }}" method="POST">
                            @csrf {{-- Token de seguridad obligatorio --}}
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nombre de la categoría</label>
                                {{-- old('nombre') mantiene lo que escribió el usuario si hubo un error de validación --}}
                                <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre') }}" required>
                                @error('nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Unidad por defecto</label>
                                <select name="unidad_default" class="form-select @error('unidad_default') is-invalid @enderror" required>
                                    <option value="">Seleccione...</option>
                                    {{-- old('unidad_default') == 'kg' ? 'selected' : '' significa: si el usuario eligió kg antes de equivocarse, dejalo seleccionado --}}
                                    <option value="kg" {{ old('unidad_default') == 'kg' ? 'selected' : '' }}>Kilogramo (kg)</option>
                                    <option value="unidad" {{ old('unidad_default') == 'unidad' ? 'selected' : '' }}>Unidad</option>
                                </select>
                                @error('unidad_default')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('categorias.index') }}" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Guardar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>