@extends('layouts.shop')

@section('title', 'Pedido #' . $order->order_number)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <a href="{{ route('orders.index') }}" class="text-pink-600 hover:text-pink-800 font-semibold mb-2 inline-block">
                ← Volver a mis pedidos
            </a>
            <h1 class="text-3xl font-bold text-gray-800">Pedido #{{ $order->order_number }}</h1>
            <p class="text-gray-500">Realizado el {{ $order->created_at->format('d/m/Y \a \l\a\s H:i') }}</p>
        </div>
        <div class="text-right space-y-3">
            <span class="px-4 py-2 rounded-full text-sm font-medium {{ $order->getStatusBadgeClass() }}">
                {{ ucfirst($order->status) }}
            </span>
            @if($order->canBeCancelled())
                <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas cancelar este pedido? El stock será devuelto a los productos.')">
                    @csrf
                    <button type="submit" class="block w-full bg-red-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-red-700 transition text-sm">
                        Cancelar Pedido
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Order Items -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <div class="p-6 border-b">
                    <h2 class="text-xl font-bold text-gray-800">Productos</h2>
                </div>
                <div class="divide-y">
                    @foreach($order->items as $item)
                    <div class="p-6 flex items-center gap-6">
                        <div class="w-20 h-20 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                            @if($item->product && $item->product->image)
                                <img src="{{ Storage::url($item->product->image) }}" alt="{{ $item->product_name }}" 
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="flex-grow">
                            <h3 class="font-semibold text-gray-800">{{ $item->product_name }}</h3>
                            <p class="text-gray-500">Cantidad: {{ $item->quantity }}</p>
                            <p class="text-gray-500">${{ number_format($item->price, 2) }} c/u</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-800">${{ number_format($item->subtotal, 2) }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Totals -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Resumen</h2>
                <div class="space-y-3">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span>${{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    @if($order->tax > 0)
                    <div class="flex justify-between text-gray-600">
                        <span>Impuestos</span>
                        <span>${{ number_format($order->tax, 2) }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between text-gray-600">
                        <span>Envío</span>
                        <span>{{ $order->shipping > 0 ? '$' . number_format($order->shipping, 2) : 'Gratis' }}</span>
                    </div>
                    <div class="flex justify-between text-xl font-bold text-gray-800 pt-3 border-t">
                        <span>Total</span>
                        <span>${{ number_format($order->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Payment Info -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Pago</h2>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Método</span>
                        <span class="font-medium">{{ ucfirst($order->payment_method) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Estado</span>
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $order->getPaymentStatusBadgeClass() }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Shipping Info -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Envío</h2>
                <div class="text-gray-600">
                    <p class="font-medium text-gray-800">{{ $order->user->name }}</p>
                    <p>{{ $order->shipping_address }}</p>
                    <p>{{ $order->shipping_city }}</p>
                    <p>Tel: {{ $order->shipping_phone }}</p>
                </div>
                @if($order->notes)
                <div class="mt-4 pt-4 border-t">
                    <p class="text-sm text-gray-500">Notas:</p>
                    <p class="text-gray-600">{{ $order->notes }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
