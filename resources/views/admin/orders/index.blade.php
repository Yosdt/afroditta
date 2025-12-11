@extends('layouts.admin')

@section('title', 'Pedidos')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Pedidos</h1>
    <p class="text-gray-600">Gestiona los pedidos de tus clientes</p>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm p-4 mb-6">
    <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap gap-4">
        <div class="flex-1 min-w-[200px]">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por número o cliente..."
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-300 focus:border-pink-500">
        </div>
        <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-300">
            <option value="">Todos los estados</option>
            <option value="pendiente" {{ request('status') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="procesando" {{ request('status') == 'procesando' ? 'selected' : '' }}>Procesando</option>
            <option value="enviado" {{ request('status') == 'enviado' ? 'selected' : '' }}>Enviado</option>
            <option value="entregado" {{ request('status') == 'entregado' ? 'selected' : '' }}>Entregado</option>
            <option value="cancelado" {{ request('status') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
        </select>
        <select name="payment_status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-300">
            <option value="">Estado de pago</option>
            <option value="pendiente" {{ request('payment_status') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="pagado" {{ request('payment_status') == 'pagado' ? 'selected' : '' }}>Pagado</option>
            <option value="fallido" {{ request('payment_status') == 'fallido' ? 'selected' : '' }}>Fallido</option>
        </select>
        <input type="date" name="date_from" value="{{ request('date_from') }}" 
               class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-300">
        <input type="date" name="date_to" value="{{ request('date_to') }}" 
               class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-300">
        <button type="submit" class="px-6 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700">
            Filtrar
        </button>
        @if(request()->hasAny(['search', 'status', 'payment_status', 'date_from', 'date_to']))
            <a href="{{ route('admin.orders.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                Limpiar
            </a>
        @endif
    </form>
</div>

<!-- Orders Table -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pedido</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cliente</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pago</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($orders as $order)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.orders.show', $order) }}" class="font-medium text-pink-600 hover:text-pink-800">
                            #{{ $order->order_number }}
                        </a>
                    </td>
                    <td class="px-6 py-4">
                        <p class="font-medium text-gray-800">{{ $order->user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $order->user->email }}</p>
                    </td>
                    <td class="px-6 py-4 font-bold text-gray-800">${{ number_format($order->total, 2) }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $order->getStatusBadgeClass() }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $order->getPaymentStatusBadgeClass() }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800">
                            Ver detalles
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                        No se encontraron pedidos
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($orders->hasPages())
    <div class="px-6 py-4 border-t">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
