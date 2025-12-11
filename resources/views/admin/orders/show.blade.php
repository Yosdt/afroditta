@extends('layouts.admin')

@section('title', 'Pedido #' . $order->order_number)

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.orders.index') }}" class="text-pink-600 hover:text-pink-800 font-semibold">
        ← Volver a pedidos
    </a>
    <div class="flex justify-between items-center mt-2">
        <h1 class="text-2xl font-bold text-gray-800">Pedido #{{ $order->order_number }}</h1>
        <span class="px-4 py-2 rounded-full text-sm font-medium {{ $order->getStatusBadgeClass() }}">
            {{ ucfirst($order->status) }}
        </span>
    </div>
    <p class="text-gray-600">{{ $order->created_at->format('d/m/Y H:i') }}</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Order Details -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Items -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="p-6 border-b">
                <h2 class="text-lg font-bold text-gray-800">Productos</h2>
            </div>
            <div class="divide-y">
                @foreach($order->items as $item)
                <div class="p-6 flex items-center gap-6">
                    <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                        @if($item->product && $item->product->image)
                            <img src="{{ Storage::url($item->product->image) }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="flex-grow">
                        <p class="font-medium text-gray-800">{{ $item->product_name }}</p>
                        <p class="text-sm text-gray-500">Cantidad: {{ $item->quantity }} × ${{ number_format($item->price, 2) }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-800">${{ number_format($item->subtotal, 2) }}</p>
                        <p class="text-sm text-green-600">Ganancia: ${{ number_format($item->getProfit(), 2) }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="p-6 bg-gray-50 border-t">
                <div class="space-y-2">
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
                    <div class="flex justify-between text-xl font-bold text-gray-800 pt-2 border-t">
                        <span>Total</span>
                        <span>${{ number_format($order->total, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-green-600 font-medium">
                        <span>Ganancia Total</span>
                        <span>${{ number_format($order->getProfit(), 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Update Status -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Actualizar Estado</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="flex gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-300">
                        <option value="pendiente" {{ $order->status == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="procesando" {{ $order->status == 'procesando' ? 'selected' : '' }}>Procesando</option>
                        <option value="enviado" {{ $order->status == 'enviado' ? 'selected' : '' }}>Enviado</option>
                        <option value="entregado" {{ $order->status == 'entregado' ? 'selected' : '' }}>Entregado</option>
                        <option value="cancelado" {{ $order->status == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700">
                        Actualizar
                    </button>
                </form>

                <form action="{{ route('admin.orders.payment', $order) }}" method="POST" class="flex gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="payment_status" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-300">
                        <option value="pendiente" {{ $order->payment_status == 'pendiente' ? 'selected' : '' }}>Pago Pendiente</option>
                        <option value="pagado" {{ $order->payment_status == 'pagado' ? 'selected' : '' }}>Pagado</option>
                        <option value="fallido" {{ $order->payment_status == 'fallido' ? 'selected' : '' }}>Fallido</option>
                    </select>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        Actualizar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Customer Info -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Cliente</h2>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-500">Nombre</p>
                    <p class="font-medium text-gray-800">{{ $order->user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Email</p>
                    <p class="font-medium text-gray-800">{{ $order->user->email }}</p>
                </div>
                <a href="{{ route('admin.users.show', $order->user) }}" class="text-pink-600 hover:text-pink-800 text-sm font-semibold">
                    Ver perfil del cliente →
                </a>
            </div>
        </div>

        <!-- Shipping Info -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Envío</h2>
            <div class="space-y-2 text-gray-600">
                <p>{{ $order->shipping_address }}</p>
                <p>{{ $order->shipping_city }}</p>
                <p>Tel: {{ $order->shipping_phone }}</p>
            </div>
        </div>

        <!-- Payment Info -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Pago</h2>
            <div class="space-y-3">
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

        <!-- Notes -->
        @if($order->notes)
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Notas</h2>
            <p class="text-gray-600">{{ $order->notes }}</p>
        </div>
        @endif
    </div>
</div>
@endsection
