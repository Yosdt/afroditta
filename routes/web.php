<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\InventoryController as AdminInventoryController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use Illuminate\Support\Facades\Route;

// Rutas públicas - Tienda (sin necesidad de registro)
Route::get('/', [ShopController::class, 'index'])->name('home');
Route::get('/tienda', [ShopController::class, 'index'])->name('shop.index');
Route::get('/producto/{product:slug}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/categoria/{category:slug}', [ShopController::class, 'category'])->name('shop.category');

// Páginas estáticas
Route::get('/nosotros', function () {
    return view('pages.about');
})->name('about');

Route::get('/contacto', function () {
    return view('pages.about');
})->name('contact');

// Rutas que requieren autenticación (cliente)
Route::middleware('auth')->group(function () {
    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Carrito
    Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
    Route::post('/carrito/agregar/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/carrito/actualizar/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/carrito/eliminar/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/carrito/vaciar', [CartController::class, 'clear'])->name('cart.clear');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Pedidos del cliente
    Route::get('/mis-pedidos', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pedido/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pedido/{order}/cancelar', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Dashboard del cliente (redirige a mis pedidos)
    Route::get('/dashboard', function () {
        return redirect()->route('orders.index');
    })->name('dashboard');
});

// Rutas de administración
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    // Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Productos
    Route::resource('products', AdminProductController::class);
    Route::patch('products/{product}/stock', [AdminProductController::class, 'updateStock'])->name('products.stock');

    // Categorías
    Route::resource('categories', AdminCategoryController::class);

    // Pedidos
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::patch('orders/{order}/payment', [AdminOrderController::class, 'updatePaymentStatus'])->name('orders.payment');

    // Usuarios
    Route::resource('users', AdminUserController::class);

    // Inventario
    Route::get('inventory', [AdminInventoryController::class, 'index'])->name('inventory.index');
    Route::patch('inventory/{product}', [AdminInventoryController::class, 'updateStock'])->name('inventory.update');
    Route::post('inventory/bulk', [AdminInventoryController::class, 'bulkUpdate'])->name('inventory.bulk');

    // Reportes
    Route::get('reports/sales', [AdminReportController::class, 'sales'])->name('reports.sales');
    Route::get('reports/products', [AdminReportController::class, 'products'])->name('reports.products');
});

require __DIR__.'/auth.php';
