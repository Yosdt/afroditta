@extends('layouts.admin')

@section('title', 'Usuario: ' . $user->name)

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.users.index') }}" class="text-pink-600 hover:text-pink-800 font-semibold">
        ← Volver a usuarios
    </a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">{{ $user->name }}</h1>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- User Info -->
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="text-center mb-6">
                <div class="w-20 h-20 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-3xl font-bold text-pink-600">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                </div>
                <h2 class="text-xl font-bold text-gray-800">{{ $user->name }}</h2>
                <p class="text-gray-500">{{ $user->email }}</p>
                @if($user->role == 'admin')
                    <span class="inline-block mt-2 px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800">Administrador</span>
                @else
                    <span class="inline-block mt-2 px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">Cliente</span>
                @endif
            </div>

            <div class="space-y-4 border-t pt-4">
                <div>
                    <p class="text-sm text-gray-500">Teléfono</p>
                    <p class="font-medium text-gray-800">{{ $user->phone ?? 'No registrado' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Dirección</p>
                    <p class="font-medium text-gray-800">{{ $user->address ?? 'No registrada' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Ciudad</p>
                    <p class="font-medium text-gray-800">{{ $user->city ?? 'No registrada' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Miembro desde</p>
                    <p class="font-medium text-gray-800">{{ $user->created_at->format('d/m/Y') }}</p>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t">
                <a href="{{ route('admin.users.edit', $user) }}" class="block w-full text-center bg-pink-600 text-white py-2 rounded-lg hover:bg-pink-700 transition">
                    Editar Usuario
                </a>
            </div>
        </div>

        <!-- Stats -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-bold text-gray-800 mb-4">Estadísticas</h3>
            <div class="space-y-4">
                <div class="flex justify-between">
                    <span class="text-gray-600">Total Pedidos</span>
                    <span class="font-bold text-gray-800">{{ $user->orders->count() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Total Gastado</span>
                    <span class="font-bold text-gray-800">${{ number_format($totalSpent, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Orders -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="p-6 border-b">
                <h2 class="text-lg font-bold text-gray-800">Últimos Pedidos</h2>
            </div>
            <div class="divide-y">
                @forelse($user->orders as $order)
                <a href="{{ route('admin.orders.show', $order) }}" class="block p-6 hover:bg-gray-50">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="font-medium text-gray-800">#{{ $order->order_number }}</p>
                            <p class="text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-800">${{ number_format($order->total, 2) }}</p>
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $order->getStatusBadgeClass() }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>
                </a>
                @empty
                <p class="p-6 text-center text-gray-500">Este usuario no tiene pedidos</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
