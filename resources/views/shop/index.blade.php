@extends('layouts.shop')

@section('title', 'Catálogo de Productos')

@section('content')
<!-- Hero Section with Video -->
@if(!request()->hasAny(['search', 'category', 'brand']))
<div class="relative h-[90vh] min-h-[600px] overflow-hidden">
    <!-- Video Background -->
    <video autoplay muted loop playsinline class="absolute inset-0 w-full h-full object-cover object-center">
        <source src="{{ asset('images/hero.mp4') }}" type="video/mp4">
    </video>
    
    <!-- Overlay -->
    <div class="absolute inset-0 bg-gradient-to-r from-black/50 via-black/30 to-transparent"></div>
    
    <!-- Content -->
    <div class="relative z-10 h-full flex items-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-xl">
                <p class="text-white/80 text-sm tracking-[0.3em] uppercase mb-4 font-light">Bienvenida a Afroditta</p>
                <h1 class="font-serif text-5xl md:text-7xl text-white mb-6 leading-tight">
                    Tu Belleza,<br>
                    <span class="text-gold">Nuestra Pasión</span>
                </h1>
                <p class="text-white/80 text-lg mb-8 leading-relaxed">
                    Descubre nuestra colección exclusiva de cosméticos y productos de belleza profesional.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#productos" class="bg-olive text-white px-8 py-4 rounded-none font-medium tracking-wide hover:bg-olive-dark transition-all duration-300">
                        Ver Productos
                    </a>
                    <a href="{{ route('about') }}" class="border border-white text-white px-8 py-4 rounded-none font-medium tracking-wide hover:bg-white hover:text-olive transition-all duration-300">
                        Conócenos
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2">
        <div class="w-6 h-10 border-2 border-white/50 rounded-full flex justify-center pt-2">
            <div class="w-1 h-3 bg-white/80 rounded-full animate-bounce"></div>
        </div>
    </div>
</div>

<!-- Categories Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <p class="text-olive text-sm tracking-[0.2em] uppercase mb-2">Nuestras Categorías</p>
            <h2 class="font-serif text-4xl text-gray-800">Compra por Categoría</h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
            @foreach($categories->take(6) as $category)
            <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="group text-center">
                <div class="aspect-square bg-cream rounded-full overflow-hidden mb-4 mx-auto w-28 h-28 flex items-center justify-center group-hover:bg-olive/10 transition-all duration-300">
                    @if($category->image)
                        <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" class="w-16 h-16 object-contain">
                    @else
                        <svg class="w-10 h-10 text-olive" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    @endif
                </div>
                <h3 class="font-medium text-gray-800 group-hover:text-olive transition">{{ $category->name }}</h3>
                <p class="text-sm text-gray-500">{{ $category->products_count ?? $category->products->count() }} productos</p>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <!-- Featured Products -->
    @if($featuredProducts->count() > 0 && !request()->hasAny(['search', 'category', 'brand']))
    <section class="mb-16">
        <div class="flex justify-between items-end mb-8">
            <div>
                <p class="text-olive text-sm tracking-[0.2em] uppercase mb-2">Selección Especial</p>
                <h2 class="font-serif text-3xl text-gray-800">Productos Destacados</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="text-olive hover:text-olive-dark transition text-sm font-medium tracking-wide">
                Ver todos →
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            @foreach($featuredProducts as $product)
            <a href="{{ route('shop.show', $product) }}" class="group">
                <div class="bg-white overflow-hidden">
                    <div class="aspect-square bg-cream relative overflow-hidden">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-300">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 bg-olive text-white text-xs font-medium px-3 py-1 tracking-wide">
                            Destacado
                        </span>
                    </div>
                    <div class="py-4">
                        <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">{{ $product->category->name ?? 'Sin categoría' }}</p>
                        <h3 class="font-medium text-gray-800 group-hover:text-olive transition mb-2">{{ $product->name }}</h3>
                        <p class="text-olive font-semibold">{{ formatCOP($product->price) }}</p>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif

    <div class="flex flex-col lg:flex-row gap-10" id="productos">
        <!-- Sidebar Filters -->
        <aside class="lg:w-64 flex-shrink-0">
            <div class="bg-white p-6 sticky top-24">
                <h3 class="font-serif text-xl text-gray-800 mb-6">Filtros</h3>
                
                <!-- Categories -->
                <div class="mb-8">
                    <h4 class="text-sm font-medium text-gray-800 mb-3 uppercase tracking-wide">Categorías</h4>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('shop.index') }}" 
                               class="block text-sm py-1 {{ !request('category') ? 'text-olive font-medium' : 'text-gray-600 hover:text-olive' }} transition">
                                Todas las categorías
                            </a>
                        </li>
                        @foreach($categories as $category)
                        <li>
                            <a href="{{ route('shop.index', ['category' => $category->slug]) }}" 
                               class="block text-sm py-1 {{ request('category') == $category->slug ? 'text-olive font-medium' : 'text-gray-600 hover:text-olive' }} transition">
                                {{ $category->name }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Brands -->
                @if($brands->count() > 0)
                <div class="mb-8">
                    <h4 class="text-sm font-medium text-gray-800 mb-3 uppercase tracking-wide">Marcas</h4>
                    <ul class="space-y-2">
                        @foreach($brands as $brand)
                        @if($brand)
                        <li>
                            <a href="{{ route('shop.index', ['brand' => $brand]) }}" 
                               class="block text-sm py-1 {{ request('brand') == $brand ? 'text-olive font-medium' : 'text-gray-600 hover:text-olive' }} transition">
                                {{ $brand }}
                            </a>
                        </li>
                        @endif
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Clear Filters -->
                @if(request()->hasAny(['category', 'brand', 'search']))
                <a href="{{ route('shop.index') }}" class="inline-block text-sm text-olive hover:text-olive-dark font-medium border-b border-olive">
                    Limpiar filtros
                </a>
                @endif
            </div>
        </aside>

        <!-- Products Grid -->
        <div class="flex-grow">
            <!-- Sort & Results -->
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
                <p class="text-gray-500 text-sm">
                    {{ $products->total() }} productos encontrados
                    @if(request('search'))
                        para "<span class="font-medium text-gray-800">{{ request('search') }}</span>"
                    @endif
                </p>
                <form action="{{ route('shop.index') }}" method="GET" class="flex items-center gap-3">
                    @foreach(request()->except('sort', 'page') as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <label class="text-sm text-gray-500">Ordenar:</label>
                    <select name="sort" onchange="this.form.submit()" 
                            class="border border-gray-200 px-4 py-2 text-sm focus:outline-none focus:border-olive bg-white">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Más recientes</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Precio: menor a mayor</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Precio: mayor a menor</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nombre A-Z</option>
                    </select>
                </form>
            </div>

            @if($products->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 gap-8">
                @foreach($products as $product)
                <div class="group">
                    <a href="{{ route('shop.show', $product) }}">
                        <div class="aspect-square bg-cream relative overflow-hidden mb-4">
                            @if($product->image)
                                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-300">
                                    <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                            @if($product->isOutOfStock())
                                <span class="absolute top-3 left-3 bg-gray-800 text-white text-xs font-medium px-3 py-1">
                                    Agotado
                                </span>
                            @endif
                        </div>
                    </a>
                    <div>
                        <a href="{{ route('shop.show', $product) }}">
                            <p class="text-xs text-gray-500 uppercase tracking-wide mb-1">{{ $product->category->name }}</p>
                            <h3 class="font-medium text-gray-800 group-hover:text-olive transition mb-1">{{ $product->name }}</h3>
                            @if($product->brand)
                                <p class="text-xs text-gray-400 mb-2">{{ $product->brand }}</p>
                            @endif
                            <p class="text-olive font-semibold">{{ formatCOP($product->price) }}</p>
                        </a>
                        @auth
                            @if(!$product->isOutOfStock())
                            <div class="mt-4" x-data="{ quantity: 1, loading: false, message: '' }">
                                <div class="flex items-center gap-2 mb-3">
                                    <button type="button" @click="quantity = Math.max(1, quantity - 1)" 
                                            class="w-8 h-8 border border-gray-200 hover:border-olive flex items-center justify-center transition">-</button>
                                    <input type="number" x-model="quantity" min="1" max="{{ $product->stock }}" 
                                           class="w-12 h-8 text-center border border-gray-200 text-sm focus:outline-none focus:border-olive">
                                    <button type="button" @click="quantity = Math.min({{ $product->stock }}, quantity + 1)" 
                                            class="w-8 h-8 border border-gray-200 hover:border-olive flex items-center justify-center transition">+</button>
                                </div>
                                <button type="button" 
                                        @click="loading = true; message = ''; 
                                               fetch('{{ route('cart.add', $product) }}', {
                                                   method: 'POST',
                                                   headers: {
                                                       'Content-Type': 'application/json',
                                                       'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                                       'Accept': 'application/json'
                                                   },
                                                   body: JSON.stringify({ quantity: quantity })
                                               })
                                               .then(r => r.json())
                                               .then(data => {
                                                   loading = false;
                                                   message = data.message;
                                                   if(data.cartCount) {
                                                       document.querySelectorAll('.cart-count').forEach(el => el.textContent = data.cartCount);
                                                   }
                                                   setTimeout(() => message = '', 3000);
                                               })
                                               .catch(() => { loading = false; message = 'Error al agregar'; })"
                                        :disabled="loading"
                                        class="w-full bg-olive text-white py-3 hover:bg-olive-dark transition text-sm font-medium tracking-wide disabled:opacity-50">
                                    <span x-show="!loading">Agregar al carrito</span>
                                    <span x-show="loading">Agregando...</span>
                                </button>
                                <p x-show="message" x-text="message" class="text-xs text-olive mt-2 text-center"></p>
                            </div>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="block mt-4 text-center border border-gray-200 text-gray-600 py-3 hover:border-olive hover:text-olive transition text-sm font-medium">
                                Inicia sesión para comprar
                            </a>
                        @endauth
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $products->links() }}
            </div>
            @else
            <div class="text-center py-16">
                <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <h3 class="font-serif text-2xl text-gray-700 mb-2">No se encontraron productos</h3>
                <p class="text-gray-500">Intenta con otros filtros o términos de búsqueda.</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
