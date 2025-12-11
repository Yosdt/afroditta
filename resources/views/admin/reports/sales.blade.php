@extends('layouts.admin')

@section('title', 'Reporte de Ventas')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Reporte de Ventas</h1>
    <p class="text-gray-600">Análisis de ventas y ganancias</p>
</div>

<!-- Date Filter -->
<div class="bg-white rounded-xl shadow-sm p-4 mb-6">
    <form action="{{ route('admin.reports.sales') }}" method="GET" class="flex flex-wrap items-center gap-4">
        <div>
            <label class="block text-sm text-gray-600 mb-1">Desde</label>
            <input type="date" name="start_date" value="{{ $startDate }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-300">
        </div>
        <div>
            <label class="block text-sm text-gray-600 mb-1">Hasta</label>
            <input type="date" name="end_date" value="{{ $endDate }}" 
                   class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-300">
        </div>
        <div class="pt-6">
            <button type="submit" class="px-6 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700">
                Generar Reporte
            </button>
        </div>
    </form>
</div>

<!-- Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Total Ventas</p>
        <p class="text-2xl font-bold text-gray-800">${{ number_format($totalSales, 2) }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Total Pedidos</p>
        <p class="text-2xl font-bold text-gray-800">{{ $totalOrders }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Promedio por Pedido</p>
        <p class="text-2xl font-bold text-gray-800">${{ number_format($averageOrder, 2) }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Ganancias</p>
        <p class="text-2xl font-bold text-green-600">${{ number_format($totalProfit, 2) }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Sales by Day -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4">Ventas por Día</h2>
        @if($salesByDay->count() > 0)
        <div class="space-y-3">
            @foreach($salesByDay as $day)
            <div class="flex justify-between items-center">
                <span class="text-gray-600">{{ \Carbon\Carbon::parse($day->date)->format('d/m/Y') }}</span>
                <div class="text-right">
                    <span class="font-bold text-gray-800">${{ number_format($day->total, 2) }}</span>
                    <span class="text-sm text-gray-500 ml-2">({{ $day->orders }} pedidos)</span>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-500 text-center py-4">No hay datos para el período seleccionado</p>
        @endif
    </div>

    <!-- Sales by Category -->
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="text-lg font-bold text-gray-800 mb-4">Ventas por Categoría</h2>
        @if($salesByCategory->count() > 0)
        <div class="space-y-3">
            @foreach($salesByCategory as $category)
            <div class="flex justify-between items-center">
                <span class="text-gray-600">{{ $category->name }}</span>
                <span class="font-bold text-gray-800">${{ number_format($category->total, 2) }}</span>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-500 text-center py-4">No hay datos para el período seleccionado</p>
        @endif
    </div>

    <!-- Payment Methods -->
    <div class="bg-white rounded-xl shadow-sm p-6 lg:col-span-2">
        <h2 class="text-lg font-bold text-gray-800 mb-4">Métodos de Pago</h2>
        @if($paymentMethods->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($paymentMethods as $method)
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-gray-600 capitalize">{{ $method->payment_method }}</p>
                <p class="text-xl font-bold text-gray-800">${{ number_format($method->total, 2) }}</p>
                <p class="text-sm text-gray-500">{{ $method->count }} pedidos</p>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-gray-500 text-center py-4">No hay datos para el período seleccionado</p>
        @endif
    </div>
</div>
@endsection
