@extends('layouts.shop')

@section('title', 'Mi Carrito')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Mi Carrito</h1>

    @if($cart->items->count() > 0)
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <!-- Cart Items -->
        <div class="divide-y">
            @foreach($cart->items as $item)
            <div class="p-6 flex items-center gap-6">
                <!-- Product Image -->
                <div class="w-24 h-24 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                    @if($item->product->image)
                        <img src="{{ Storage::url($item->product->image) }}" alt="{{ $item->product->name }}" 
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif
                </div>

                <!-- Product Info -->
                <div class="flex-grow">
                    <a href="{{ route('shop.show', $item->product) }}" class="font-semibold text-gray-800 hover:text-pink-600">
                        {{ $item->product->name }}
                    </a>
                    <p class="text-sm text-gray-500">{{ $item->product->category->name }}</p>
                    <p class="text-pink-600 font-bold">{{ formatCOP($item->price) }}</p>
                </div>

                <!-- Quantity -->
                <div class="flex items-center gap-2">
                    <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center">
                        @csrf
                        @method('PATCH')
                        <div class="flex items-center border border-gray-300 rounded-lg">
                            <button type="submit" name="quantity" value="{{ max(1, $item->quantity - 1) }}" 
                                    class="px-3 py-1 text-gray-600 hover:bg-gray-100">-</button>
                            <span class="px-4 py-1 text-center min-w-[3rem]">{{ $item->quantity }}</span>
                            @if($item->quantity >= $item->product->stock)
                                <button type="button" disabled 
                                        class="px-3 py-1 text-gray-300 cursor-not-allowed" title="Stock máximo alcanzado">+</button>
                            @else
                                <button type="submit" name="quantity" value="{{ min($item->product->stock, $item->quantity + 1) }}" 
                                        class="px-3 py-1 text-gray-600 hover:bg-gray-100">+</button>
                            @endif
                        </div>
                    </form>
                    <div class="text-xs text-gray-500">
                        Stock: {{ $item->product->stock }}
                    </div>
                </div>

                <!-- Subtotal -->
                <div class="text-right min-w-[100px]">
                    <p class="font-bold text-gray-800">{{ formatCOP($item->getSubtotal()) }}</p>
                </div>

                <!-- Remove -->
                <form action="{{ route('cart.remove', $item) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500 hover:text-red-700 p-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </form>
            </div>
            @endforeach
        </div>

        <!-- Cart Summary -->
        <div class="bg-gray-50 p-6">
            <div class="flex justify-between items-center mb-4">
                <span class="text-gray-600">Subtotal ({{ $cart->getItemCount() }} productos)</span>
                <span class="text-2xl font-bold text-gray-800">{{ formatCOP($cart->getTotal()) }}</span>
            </div>

            <div class="flex flex-col sm:flex-row gap-4">
                <form action="{{ route('cart.clear') }}" method="POST" class="sm:flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-6 py-3 border border-gray-300 rounded-xl text-gray-700 hover:bg-gray-100 transition font-semibold">
                        Vaciar carrito
                    </button>
                </form>
                <a href="{{ route('checkout.index') }}" class="sm:flex-1 px-6 py-3 bg-pink-600 text-white rounded-xl hover:bg-pink-700 transition font-semibold text-center">
                    Proceder al pago
                </a>
            </div>
        </div>
    </div>

    <div class="mt-6 text-center">
        <a href="{{ route('shop.index') }}" class="text-pink-600 hover:text-pink-800 font-semibold">
            ← Continuar comprando
        </a>
    </div>

    @else
    <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
        <svg class="w-24 h-24 mx-auto text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
        <h2 class="text-2xl font-bold text-gray-700 mb-2">Tu carrito está vacío</h2>
        <p class="text-gray-500 mb-6">¡Explora nuestra tienda y encuentra productos increíbles!</p>
        <a href="{{ route('shop.index') }}" class="inline-block bg-pink-600 text-white px-8 py-3 rounded-xl font-semibold hover:bg-pink-700 transition">
            Ir a la tienda
        </a>
    </div>
    @endif
</div>
@endsection
