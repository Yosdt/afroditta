@extends('layouts.shop')

@section('title', $product->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="mb-8">
        <ol class="flex items-center space-x-2 text-sm text-gray-500">
            <li><a href="{{ route('home') }}" class="hover:text-pink-600">Inicio</a></li>
            <li><span>/</span></li>
            <li><a href="{{ route('shop.index') }}" class="hover:text-pink-600">Tienda</a></li>
            <li><span>/</span></li>
            <li><a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="hover:text-pink-600">{{ $product->category->name }}</a></li>
            <li><span>/</span></li>
            <li class="text-gray-800 font-medium">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Product Image -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="aspect-square bg-gray-100">
                @if($product->image)
                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" 
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                        <svg class="w-32 h-32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                @endif
            </div>
        </div>

        <!-- Product Info -->
        <div>
            <div class="mb-4">
                <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" 
                   class="text-sm text-pink-600 hover:text-pink-800 font-medium">
                    {{ $product->category->name }}
                </a>
            </div>

            <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $product->name }}</h1>
            
            @if($product->brand)
                <p class="text-gray-500 mb-4">Marca: <span class="font-medium">{{ $product->brand }}</span></p>
            @endif

            <p class="text-4xl font-bold text-pink-600 mb-6">{{ formatCOP($product->price) }}</p>

            <!-- Stock Status -->
            <div class="mb-6">
                @if($product->isOutOfStock())
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        Agotado
                    </span>
                @elseif($product->isLowStock())
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        Últimas {{ $product->stock }} unidades
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        En stock
                    </span>
                @endif
            </div>

            <!-- Add to Cart -->
            @auth
                @if(!$product->isOutOfStock())
                <form action="{{ route('cart.add', $product) }}" method="POST" class="mb-8">
                    @csrf
                    <div class="flex items-center gap-4 mb-4">
                        <label class="text-gray-700 font-medium">Cantidad:</label>
                        <div class="flex items-center border border-gray-300 rounded-lg">
                            <button type="button" onclick="decrementQty()" class="px-4 py-2 text-gray-600 hover:bg-gray-100">-</button>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" 
                                   class="w-16 text-center border-0 focus:ring-0">
                            <button type="button" onclick="incrementQty()" class="px-4 py-2 text-gray-600 hover:bg-gray-100">+</button>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-pink-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-pink-700 transition flex items-center justify-center gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        Agregar al carrito
                    </button>
                </form>
                @else
                <div class="mb-8 p-4 bg-gray-100 rounded-xl text-center">
                    <p class="text-gray-600">Este producto no está disponible actualmente.</p>
                </div>
                @endif
            @else
                <div class="mb-8">
                    <a href="{{ route('login') }}" class="block w-full bg-pink-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-pink-700 transition text-center">
                        Inicia sesión para comprar
                    </a>
                    <p class="text-center text-gray-500 mt-2">
                        ¿No tienes cuenta? <a href="{{ route('register') }}" class="text-pink-600 hover:text-pink-800">Regístrate aquí</a>
                    </p>
                </div>
            @endauth

            <!-- Description -->
            @if($product->description)
            <div class="border-t pt-6">
                <h3 class="text-lg font-bold text-gray-800 mb-3">Descripción</h3>
                <div class="text-gray-600 prose">
                    {!! nl2br(e($product->description)) !!}
                </div>
            </div>
            @endif

            <!-- SKU -->
            @if($product->sku)
            <div class="border-t pt-6 mt-6">
                <p class="text-sm text-gray-500">SKU: {{ $product->sku }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
    <section class="mt-16">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Productos Relacionados</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($relatedProducts as $related)
            <a href="{{ route('shop.show', $related) }}" class="group">
                <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition">
                    <div class="aspect-square bg-gray-100 overflow-hidden">
                        @if($related->image)
                            <img src="{{ Storage::url($related->image) }}" alt="{{ $related->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-800 group-hover:text-pink-600 transition truncate">{{ $related->name }}</h3>
                        <p class="text-pink-600 font-bold text-lg">{{ formatCOP($related->price) }}</p>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </section>
    @endif
</div>

<script>
function incrementQty() {
    const input = document.getElementById('quantity');
    const max = parseInt(input.max);
    const current = parseInt(input.value);
    if (current < max) {
        input.value = current + 1;
    }
}

function decrementQty() {
    const input = document.getElementById('quantity');
    const current = parseInt(input.value);
    if (current > 1) {
        input.value = current - 1;
    }
}
</script>
@endsection
