<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController; // <-- IMPORTANTE: esta línea
use App\Http\Controllers\HistorialController;
use Illuminate\Support\Facades\Route;
use App\Models\Venta;
use App\Models\VentaDetalle;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    // Si el usuario ya inició sesión, lo mandamos al dashboard
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    // Si no, lo mandamos al login
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    // 1. Ventas del día
    $ventasHoy = Venta::whereDate('fecha', today())->sum('total');
    
    // 2. Ganancia del día
    $gananciaHoy = VentaDetalle::whereHas('venta', fn($q) => $q->whereDate('fecha', today()))
        ->get()
        ->sum(fn($d) => ($d->precio_unitario - ($d->producto->precio_compra ?? 0)) * $d->cantidad);

    // 3. Top 5 productos más vendidos
    $topProductos = VentaDetalle::select('nombre_producto', DB::raw('SUM(cantidad) as total_vendido'))
        ->groupBy('nombre_producto')
        ->orderByDesc('total_vendido')
        ->limit(5)
        ->get();

    return view('dashboard', compact('ventasHoy', 'gananciaHoy', 'topProductos'));
})->middleware(['auth', 'verified'])->name('dashboard');

// ---- Rutas para cualquier usuario logueado ----
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // ---- RUTAS DE VENTAS (POS) ----
    Route::get('/ventas/crear', [VentaController::class, 'create'])->name('ventas.create');
    Route::post('/ventas', [VentaController::class, 'store'])->name('ventas.store');

       // Rutas de Historial (Todos pueden verlas, pero filtradas)
    Route::get('/ventas/historial', [HistorialController::class, 'index'])->name('ventas.historial');
    Route::get('/ventas/{venta}/ticket', [HistorialController::class, 'show'])->name('ventas.ticket');
});

// ---- Rutas SOLO para admins ----
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('categorias', CategoriaController::class);
    Route::resource('productos', ProductoController::class);
});



require __DIR__.'/auth.php';