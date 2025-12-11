@extends('layouts.shop')

@section('title', 'Finalizar Compra')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-8">Finalizar Compra</h1>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Shipping Info -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Información de Envío</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Dirección de envío *</label>
                            <input type="text" name="shipping_address" value="{{ old('shipping_address', auth()->user()->address) }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-300 focus:border-pink-500"
                                   placeholder="Calle, número, colonia...">
                            @error('shipping_address')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Ciudad *</label>
                            <input type="text" name="shipping_city" value="{{ old('shipping_city', auth()->user()->city) }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-300 focus:border-pink-500"
                                   placeholder="Ciudad">
                            @error('shipping_city')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Teléfono *</label>
                            <input type="text" name="shipping_phone" value="{{ old('shipping_phone', auth()->user()->phone) }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-300 focus:border-pink-500"
                                   placeholder="Teléfono de contacto">
                            @error('shipping_phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Método de Pago</h2>
                    
                    <div class="space-y-4">
                        <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:border-pink-500 transition">
                            <input type="radio" name="payment_method" value="efectivo" checked class="text-pink-600 focus:ring-pink-500">
                            <span class="ml-3">
                                <span class="block font-medium text-gray-800">Pago en efectivo</span>
                                <span class="block text-sm text-gray-500">Paga al recibir tu pedido</span>
                            </span>
                        </label>

                        <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:border-pink-500 transition">
                            <input type="radio" name="payment_method" value="transferencia" class="text-pink-600 focus:ring-pink-500">
                            <span class="ml-3">
                                <span class="block font-medium text-gray-800">Transferencia bancaria</span>
                                <span class="block text-sm text-gray-500">Te enviaremos los datos de la cuenta</span>
                            </span>
                        </label>

                        <label class="flex items-center p-4 border border-gray-300 rounded-lg cursor-pointer hover:border-pink-500 transition">
                            <input type="radio" name="payment_method" value="tarjeta" class="text-pink-600 focus:ring-pink-500">
                            <span class="ml-3">
                                <span class="block font-medium text-gray-800">Tarjeta de crédito/débito</span>
                                <span class="block text-sm text-gray-500">Pago seguro con tarjeta</span>
                            </span>
                        </label>
                    </div>

                    <div class="mt-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Notas adicionales (opcional)</label>
                        <textarea name="notes" rows="3" 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-300 focus:border-pink-500"
                                  placeholder="Instrucciones especiales para la entrega...">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-4">
                    <h2 class="text-xl font-bold text-gray-800 mb-6">Resumen del Pedido</h2>
                    
                    <div class="divide-y">
                        @foreach($cart->items as $item)
                        <div class="py-4 flex gap-4">
                            <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                @if($item->product->image)
                                    <img src="{{ Storage::url($item->product->image) }}" alt="{{ $item->product->name }}" 
                                         class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="flex-grow">
                                <p class="font-medium text-gray-800 text-sm">{{ $item->product->name }}</p>
                                <p class="text-gray-500 text-sm">Cantidad: {{ $item->quantity }}</p>
                            </div>
                            <p class="font-semibold text-gray-800">${{ number_format($item->getSubtotal(), 2) }}</p>
                        </div>
                        @endforeach
                    </div>

                    <div class="border-t pt-4 mt-4 space-y-2">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span>${{ number_format($cart->getTotal(), 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Envío</span>
                            <span>Gratis</span>
                        </div>
                        <div class="flex justify-between text-xl font-bold text-gray-800 pt-2 border-t">
                            <span>Total</span>
                            <span>${{ number_format($cart->getTotal(), 2) }}</span>
                        </div>
                    </div>

                    <button type="submit" class="w-full mt-6 bg-pink-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-pink-700 transition">
                        Confirmar Pedido
                    </button>

                    <a href="{{ route('cart.index') }}" class="block text-center mt-4 text-pink-600 hover:text-pink-800 font-semibold">
                        ← Volver al carrito
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
