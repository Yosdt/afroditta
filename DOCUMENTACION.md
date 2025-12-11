# Documentación Técnica - Afroditta E-commerce

## 📋 Índice
1. [Arquitectura del Proyecto](#arquitectura-del-proyecto)
2. [Estructura de Archivos](#estructura-de-archivos)
3. [Modelos y Relaciones](#modelos-y-relaciones)
4. [Rutas y Controladores](#rutas-y-controladores)
5. [Middleware](#middleware)
6. [Vistas y Layouts](#vistas-y-layouts)
7. [Autenticación y Roles](#autenticación-y-roles)
8. [Base de Datos](#base-de-datos)
9. [Helpers Personalizados](#helpers-personalizados)
10. [Preguntas Frecuentes de Examen](#preguntas-frecuentes-de-examen)

---

## 🏗️ Arquitectura del Proyecto

### Stack Tecnológico
- **Framework**: Laravel 12
- **Autenticación**: Laravel Breeze
- **Frontend**: Blade Templates + Tailwind CSS + Alpine.js
- **Base de Datos**: SQLite (desarrollo) / MySQL (producción)
- **Build Tool**: Vite

### Patrón de Diseño
Laravel sigue el patrón **MVC (Model-View-Controller)**:
- **Model**: Representa los datos y la lógica de negocio (`app/Models/`)
- **View**: Presenta los datos al usuario (`resources/views/`)
- **Controller**: Maneja las solicitudes HTTP y coordina Model-View (`app/Http/Controllers/`)

---

## 📁 Estructura de Archivos

```
Afroditta/
├── app/
│   ├── Helpers/
│   │   └── helpers.php          # Funciones globales (formatCOP)
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/           # Controladores del panel admin
│   │   │   │   ├── CategoryController.php
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── InventoryController.php
│   │   │   │   ├── OrderController.php
│   │   │   │   ├── ProductController.php
│   │   │   │   ├── ReportController.php
│   │   │   │   └── UserController.php
│   │   │   ├── CartController.php
│   │   │   ├── CheckoutController.php
│   │   │   ├── OrderController.php
│   │   │   ├── ProfileController.php
│   │   │   └── ShopController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   └── Models/
│       ├── Cart.php
│       ├── CartItem.php
│       ├── Category.php
│       ├── Order.php
│       ├── OrderItem.php
│       ├── Product.php
│       └── User.php
├── database/
│   ├── migrations/              # Migraciones de BD
│   └── seeders/
│       └── DatabaseSeeder.php   # Datos de prueba
├── resources/
│   └── views/
│       ├── admin/               # Vistas del panel admin
│       ├── auth/                # Login, Register
│       ├── cart/                # Carrito
│       ├── checkout/            # Proceso de pago
│       ├── layouts/             # Layouts base
│       │   ├── admin.blade.php
│       │   ├── guest.blade.php
│       │   └── shop.blade.php
│       ├── orders/              # Pedidos del cliente
│       ├── pages/               # Páginas estáticas
│       └── shop/                # Tienda pública
├── routes/
│   ├── web.php                  # Rutas principales
│   └── auth.php                 # Rutas de autenticación
└── public/
    └── images/                  # Imágenes y videos
```

---

## 🗃️ Modelos y Relaciones

### Diagrama de Relaciones (ERD)

```
User (1) -----> (N) Order
User (1) -----> (1) Cart
Cart (1) -----> (N) CartItem
CartItem (N) <----- (1) Product
Order (1) -----> (N) OrderItem
OrderItem (N) <----- (1) Product
Product (N) <----- (1) Category
```

### User.php
```php
// Campos: id, name, email, password, role, phone, address, city
// role puede ser: 'cliente' o 'admin'

// Relaciones
public function orders(): HasMany
{
    return $this->hasMany(Order::class);
}

public function cart(): HasOne
{
    return $this->hasOne(Cart::class);
}

// Métodos importantes
public function isAdmin(): bool
{
    return $this->role === 'admin';
}

public function getOrCreateCart(): Cart
{
    return $this->cart ?? $this->cart()->create();
}
```

### Product.php
```php
// Campos: id, category_id, name, slug, description, price, cost_price, 
//         stock, min_stock, image, brand, sku, is_active, is_featured

// Relaciones
public function category(): BelongsTo
{
    return $this->belongsTo(Category::class);
}

public function orderItems(): HasMany
{
    return $this->hasMany(OrderItem::class);
}

// Scopes (consultas reutilizables)
public function scopeActive($query)
{
    return $query->where('is_active', true);
}

public function scopeFeatured($query)
{
    return $query->where('is_featured', true);
}

// Métodos
public function isOutOfStock(): bool
{
    return $this->stock <= 0;
}

public function isLowStock(): bool
{
    return $this->stock <= $this->min_stock;
}
```

### Category.php
```php
// Campos: id, name, slug, description, image, is_active

public function products(): HasMany
{
    return $this->hasMany(Product::class);
}
```

### Cart.php
```php
// Campos: id, user_id

public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}

public function items(): HasMany
{
    return $this->hasMany(CartItem::class);
}

public function getTotal(): float
{
    return $this->items->sum(function ($item) {
        return $item->price * $item->quantity;
    });
}

public function getItemCount(): int
{
    return $this->items->sum('quantity');
}
```

### Order.php
```php
// Campos: id, user_id, order_number, status, payment_status, payment_method,
//         subtotal, tax, shipping, total, shipping_address, notes

// Estados posibles
// status: pendiente, procesando, enviado, entregado, cancelado
// payment_status: pendiente, pagado, fallido, reembolsado

public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}

public function items(): HasMany
{
    return $this->hasMany(OrderItem::class);
}
```

---

## 🛣️ Rutas y Controladores

### Rutas Públicas (sin autenticación)
```php
// routes/web.php

Route::get('/', [ShopController::class, 'index'])->name('home');
Route::get('/tienda', [ShopController::class, 'index'])->name('shop.index');
Route::get('/producto/{product:slug}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/categoria/{category:slug}', [ShopController::class, 'category'])->name('shop.category');
Route::get('/nosotros', fn() => view('pages.about'))->name('about');
```

**Nota**: `{product:slug}` usa **Route Model Binding implícito** con el campo `slug` en lugar de `id`.

### Rutas Protegidas (requieren autenticación)
```php
Route::middleware('auth')->group(function () {
    // Carrito
    Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
    Route::post('/carrito/agregar/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/carrito/actualizar/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/carrito/eliminar/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
    
    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    
    // Pedidos del cliente
    Route::get('/mis-pedidos', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pedido/{order}', [OrderController::class, 'show'])->name('orders.show');
});
```

### Rutas de Administración
```php
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // CRUD completo con Resource
    Route::resource('products', AdminProductController::class);
    Route::resource('categories', AdminCategoryController::class);
    Route::resource('users', AdminUserController::class);
    
    // Rutas personalizadas
    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    
    // Reportes
    Route::get('reports/sales', [AdminReportController::class, 'sales'])->name('reports.sales');
    Route::get('reports/products', [AdminReportController::class, 'products'])->name('reports.products');
});
```

**Importante**: 
- `prefix('admin')` → Todas las URLs empiezan con `/admin`
- `name('admin.')` → Todos los nombres de ruta empiezan con `admin.`
- `middleware(['auth', 'admin'])` → Requiere autenticación Y ser admin

### Route Resource
`Route::resource('products', ProductController::class)` genera automáticamente:

| Método HTTP | URI | Acción | Nombre de Ruta |
|-------------|-----|--------|----------------|
| GET | /products | index | products.index |
| GET | /products/create | create | products.create |
| POST | /products | store | products.store |
| GET | /products/{product} | show | products.show |
| GET | /products/{product}/edit | edit | products.edit |
| PUT/PATCH | /products/{product} | update | products.update |
| DELETE | /products/{product} | destroy | products.destroy |

---

## 🔒 Middleware

### AdminMiddleware.php
```php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Verifica si el usuario está autenticado Y es admin
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Acceso no autorizado. Solo administradores.');
        }

        return $next($request);
    }
}
```

### Registro del Middleware (bootstrap/app.php)
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin' => \App\Http\Middleware\AdminMiddleware::class,
    ]);
})
```

### Flujo del Middleware
```
Request → auth middleware → admin middleware → Controller → Response
                ↓                   ↓
           No autenticado?     No es admin?
                ↓                   ↓
           Redirect login      Abort 403
```

---

## 🎨 Vistas y Layouts

### Sistema de Layouts (Blade Inheritance)

**Layout Base (shop.blade.php)**:
```blade
<!DOCTYPE html>
<html>
<head>
    <title>{{ config('app.name') }} - @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <!-- Header -->
    <header>...</header>
    
    <!-- Contenido dinámico -->
    <main>
        @yield('content')
    </main>
    
    <!-- Footer -->
    <footer>...</footer>
</body>
</html>
```

**Vista Hija (shop/index.blade.php)**:
```blade
@extends('layouts.shop')

@section('title', 'Catálogo de Productos')

@section('content')
    <!-- Contenido específico de esta página -->
@endsection
```

### Directivas Blade Importantes

```blade
{{-- Variables --}}
{{ $variable }}                    {{-- Escapa HTML (seguro) --}}
{!! $variable !!}                  {{-- Sin escapar (cuidado con XSS) --}}

{{-- Condicionales --}}
@if($condition)
@elseif($other)
@else
@endif

@unless($condition)  {{-- Equivale a @if(!$condition) --}}
@endunless

@isset($variable)    {{-- Verifica si existe y no es null --}}
@endisset

@empty($variable)    {{-- Verifica si está vacío --}}
@endempty

{{-- Autenticación --}}
@auth                {{-- Si está autenticado --}}
@endauth

@guest               {{-- Si NO está autenticado --}}
@endguest

{{-- Loops --}}
@foreach($items as $item)
    {{ $loop->index }}      {{-- Índice (0-based) --}}
    {{ $loop->iteration }}  {{-- Iteración (1-based) --}}
    {{ $loop->first }}      {{-- ¿Es el primero? --}}
    {{ $loop->last }}       {{-- ¿Es el último? --}}
    {{ $loop->count }}      {{-- Total de items --}}
@endforeach

@forelse($items as $item)
    {{ $item->name }}
@empty
    <p>No hay items</p>
@endforelse

{{-- CSRF Protection --}}
@csrf                {{-- Genera token CSRF para formularios POST --}}

{{-- Method Spoofing --}}
@method('PUT')       {{-- Para formularios PUT/PATCH/DELETE --}}
@method('DELETE')

{{-- Incluir otras vistas --}}
@include('partials.header')
@include('partials.card', ['title' => 'Mi título'])

{{-- Componentes --}}
<x-input-label for="email" :value="__('Email')" />
```

---

## 👤 Autenticación y Roles

### Laravel Breeze
Breeze proporciona:
- Registro de usuarios
- Login/Logout
- Recuperación de contraseña
- Verificación de email
- Vistas prediseñadas

### Sistema de Roles Personalizado

**Migración para agregar rol**:
```php
Schema::table('users', function (Blueprint $table) {
    $table->enum('role', ['cliente', 'admin'])->default('cliente');
});
```

**En el Modelo User**:
```php
public function isAdmin(): bool
{
    return $this->role === 'admin';
}
```

**Protección en Controladores**:
```php
// Opción 1: En el constructor
public function __construct()
{
    $this->middleware('admin');
}

// Opción 2: En las rutas
Route::middleware('admin')->group(function () {
    // rutas protegidas
});
```

**Protección en Vistas**:
```blade
@if(auth()->user()->isAdmin())
    <a href="{{ route('admin.dashboard') }}">Panel Admin</a>
@endif
```

---

## 🗄️ Base de Datos

### Migraciones

Las migraciones son como "control de versiones" para la base de datos.

**Crear migración**:
```bash
php artisan make:migration create_products_table
php artisan make:migration add_role_to_users_table
```

**Estructura de una migración**:
```php
public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();                              // BIGINT UNSIGNED AUTO_INCREMENT
        $table->foreignId('category_id')           // BIGINT UNSIGNED
              ->constrained()                      // FK a categories.id
              ->onDelete('cascade');               // Eliminar productos si se elimina categoría
        $table->string('name');                    // VARCHAR(255)
        $table->string('slug')->unique();          // VARCHAR(255) UNIQUE
        $table->text('description')->nullable();   // TEXT, puede ser NULL
        $table->decimal('price', 10, 2);           // DECIMAL(10,2)
        $table->integer('stock')->default(0);      // INT, default 0
        $table->boolean('is_active')->default(true);
        $table->timestamps();                      // created_at, updated_at
    });
}

public function down(): void
{
    Schema::dropIfExists('products');
}
```

**Comandos de migración**:
```bash
php artisan migrate              # Ejecutar migraciones pendientes
php artisan migrate:rollback     # Revertir última migración
php artisan migrate:fresh        # Eliminar todo y migrar de nuevo
php artisan migrate:fresh --seed # Fresh + ejecutar seeders
```

### Seeders

Los seeders insertan datos de prueba.

```php
// database/seeders/DatabaseSeeder.php
public function run(): void
{
    // Crear admin
    User::create([
        'name' => 'Administrador',
        'email' => 'admin@afroditta.com',
        'password' => Hash::make('password'),
        'role' => 'admin',
    ]);
    
    // Crear categorías
    $categoria = Category::create([
        'name' => 'Maquillaje',
        'slug' => 'maquillaje',
    ]);
    
    // Crear productos
    Product::create([
        'category_id' => $categoria->id,
        'name' => 'Base de Maquillaje',
        'slug' => 'base-de-maquillaje',
        'price' => 54000,
        'stock' => 50,
    ]);
}
```

**Ejecutar seeders**:
```bash
php artisan db:seed
```

---

## 🔧 Helpers Personalizados

### Crear Helper Global

**1. Crear archivo** `app/Helpers/helpers.php`:
```php
<?php

if (!function_exists('formatCOP')) {
    function formatCOP($amount): string
    {
        return '$' . number_format($amount, 0, ',', '.');
    }
}
```

**2. Registrar en composer.json**:
```json
"autoload": {
    "files": [
        "app/Helpers/helpers.php"
    ]
}
```

**3. Regenerar autoload**:
```bash
composer dump-autoload
```

**4. Usar en cualquier parte**:
```blade
{{ formatCOP($product->price) }}  {{-- Muestra: $54.000 --}}
```

---

## ❓ Preguntas Frecuentes de Examen

### 1. ¿Qué es el patrón MVC?
**R:** Model-View-Controller. Separa la aplicación en tres capas:
- **Model**: Datos y lógica de negocio
- **View**: Interfaz de usuario
- **Controller**: Intermediario que procesa requests

### 2. ¿Qué es Route Model Binding?
**R:** Laravel automáticamente inyecta el modelo basándose en el parámetro de la ruta.
```php
// En la ruta
Route::get('/producto/{product:slug}', [ShopController::class, 'show']);

// En el controlador, $product ya es una instancia del modelo
public function show(Product $product)
{
    return view('shop.show', compact('product'));
}
```

### 3. ¿Para qué sirve @csrf?
**R:** Protege contra ataques CSRF (Cross-Site Request Forgery). Genera un token único que Laravel verifica en cada solicitud POST/PUT/DELETE.

### 4. ¿Cuál es la diferencia entre `{{ }}` y `{!! !!}`?
**R:** 
- `{{ $var }}` escapa caracteres HTML (previene XSS)
- `{!! $var !!}` NO escapa, renderiza HTML crudo (usar con cuidado)

### 5. ¿Qué es un Middleware?
**R:** Es un filtro que intercepta las solicitudes HTTP antes de llegar al controlador. Se usa para autenticación, autorización, logging, etc.

### 6. ¿Qué hace `php artisan migrate:fresh --seed`?
**R:** Elimina todas las tablas, ejecuta todas las migraciones desde cero, y luego ejecuta los seeders para insertar datos de prueba.

### 7. ¿Cómo se define una relación uno a muchos?
**R:**
```php
// En Category (el "uno")
public function products(): HasMany
{
    return $this->hasMany(Product::class);
}

// En Product (el "muchos")
public function category(): BelongsTo
{
    return $this->belongsTo(Category::class);
}
```

### 8. ¿Qué es Eloquent?
**R:** Es el ORM (Object-Relational Mapping) de Laravel. Permite interactuar con la base de datos usando objetos PHP en lugar de SQL directo.

### 9. ¿Cómo se protege una ruta solo para administradores?
**R:**
```php
Route::middleware(['auth', 'admin'])->group(function () {
    // Rutas protegidas
});
```

### 10. ¿Qué es un Scope en Eloquent?
**R:** Es una consulta reutilizable definida en el modelo.
```php
// Definición
public function scopeActive($query)
{
    return $query->where('is_active', true);
}

// Uso
Product::active()->get();
```

### 11. ¿Qué hace `compact('variable')`?
**R:** Crea un array asociativo con el nombre de la variable como clave.
```php
$products = Product::all();
return view('shop.index', compact('products'));
// Equivale a: ['products' => $products]
```

### 12. ¿Cómo funciona la validación en Laravel?
**R:**
```php
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'price' => 'required|numeric|min:0',
    ]);
    
    // Si falla, redirige automáticamente con errores
    // Si pasa, continúa con $validated
}
```

### 13. ¿Qué es Vite en Laravel?
**R:** Es el bundler de assets (CSS, JS) que reemplazó a Laravel Mix. Compila y optimiza los archivos frontend.
```bash
npm run dev   # Desarrollo con hot reload
npm run build # Producción (minificado)
```

### 14. ¿Cómo se hace una consulta con Eloquent?
**R:**
```php
// Todos los productos
Product::all();

// Con condiciones
Product::where('is_active', true)->get();

// Con relaciones (Eager Loading)
Product::with('category')->get();

// Paginación
Product::paginate(12);

// Ordenar
Product::orderBy('created_at', 'desc')->get();
```

### 15. ¿Qué es Eager Loading y por qué es importante?
**R:** Carga las relaciones en una sola consulta para evitar el problema N+1.
```php
// ❌ Problema N+1 (1 consulta + N consultas por cada producto)
$products = Product::all();
foreach ($products as $product) {
    echo $product->category->name; // Consulta por cada iteración
}

// ✅ Eager Loading (solo 2 consultas)
$products = Product::with('category')->get();
foreach ($products as $product) {
    echo $product->category->name; // Ya está cargado
}
```

---

## 🚀 Comandos Útiles

```bash
# Servidor de desarrollo
php artisan serve

# Crear controlador
php artisan make:controller ProductController
php artisan make:controller Admin/ProductController --resource

# Crear modelo con migración
php artisan make:model Product -m

# Crear middleware
php artisan make:middleware AdminMiddleware

# Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Ver rutas
php artisan route:list

# Tinker (consola interactiva)
php artisan tinker
```

---

## 📊 Resumen de la Arquitectura

```
┌─────────────────────────────────────────────────────────────┐
│                        CLIENTE                               │
│                    (Navegador Web)                           │
└─────────────────────────┬───────────────────────────────────┘
                          │ HTTP Request
                          ▼
┌─────────────────────────────────────────────────────────────┐
│                      ROUTES                                  │
│                   (web.php, auth.php)                        │
└─────────────────────────┬───────────────────────────────────┘
                          │
                          ▼
┌─────────────────────────────────────────────────────────────┐
│                    MIDDLEWARE                                │
│              (auth, admin, csrf, etc.)                       │
└─────────────────────────┬───────────────────────────────────┘
                          │
                          ▼
┌─────────────────────────────────────────────────────────────┐
│                   CONTROLLERS                                │
│    (ShopController, CartController, AdminController...)      │
└─────────────────────────┬───────────────────────────────────┘
                          │
              ┌───────────┴───────────┐
              ▼                       ▼
┌─────────────────────┐   ┌─────────────────────┐
│       MODELS        │   │        VIEWS        │
│  (Eloquent ORM)     │   │   (Blade Templates) │
│                     │   │                     │
│  User, Product,     │   │  layouts/, shop/,   │
│  Category, Order... │   │  admin/, auth/...   │
└─────────┬───────────┘   └─────────────────────┘
          │
          ▼
┌─────────────────────┐
│     DATABASE        │
│  (SQLite/MySQL)     │
└─────────────────────┘
```

---

**¡Buena suerte en tu examen! 🎓**
