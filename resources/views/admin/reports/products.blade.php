@extends('layouts.admin')

@section('title', 'Reporte de Productos')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Reporte de Productos</h1>
    <p class="text-gray-600">Análisis de productos más vendidos</p>
</div>

<!-- Date Filter -->
<div class="bg-white rounded-xl shadow-sm p-4 mb-6">
    <form action="{{ route('admin.reports.products') }}" method="GET" class="flex flex-wrap items-center gap-4">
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

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Top Selling Products -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="p-6 border-b">
            <h2 class="text-lg font-bold text-gray-800">Productos Más Vendidos</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Unidades</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ingresos</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($topProducts as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $product->product_name }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $product->total_quantity }}</td>
                        <td class="px-6 py-4 font-bold text-gray-800">${{ number_format($product->total_revenue, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center text-gray-500">No hay datos</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Most Profitable Products -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="p-6 border-b">
            <h2 class="text-lg font-bold text-gray-800">Productos con Mayor Ganancia</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ganancia</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($mostProfitable as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $product->product_name }}</td>
                        <td class="px-6 py-4 font-bold text-green-600">${{ number_format($product->profit, 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2" class="px-6 py-8 text-center text-gray-500">No hay datos</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
