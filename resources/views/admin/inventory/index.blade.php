@extends('layouts.admin')

@section('title', 'Inventario')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Inventario</h1>
    <p class="text-gray-600">Control de stock de productos</p>
</div>

<!-- Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Total Productos</p>
        <p class="text-2xl font-bold text-gray-800">{{ $totalProducts }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Stock Bajo</p>
        <p class="text-2xl font-bold text-yellow-600">{{ $lowStockCount }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Sin Stock</p>
        <p class="text-2xl font-bold text-red-600">{{ $outOfStockCount }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <p class="text-sm text-gray-500">Valor del Inventario</p>
        <p class="text-2xl font-bold text-green-600">${{ number_format($totalValue, 2) }}</p>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow-sm p-4 mb-6">
    <form action="{{ route('admin.inventory.index') }}" method="GET" class="flex flex-wrap gap-4">
        <div class="flex-1 min-w-[200px]">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por nombre o SKU..."
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-300 focus:border-pink-500">
        </div>
        <select name="filter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-300">
            <option value="">Todos</option>
            <option value="low" {{ request('filter') == 'low' ? 'selected' : '' }}>Stock Bajo</option>
            <option value="out" {{ request('filter') == 'out' ? 'selected' : '' }}>Sin Stock</option>
            <option value="ok" {{ request('filter') == 'ok' ? 'selected' : '' }}>Stock OK</option>
        </select>
        <button type="submit" class="px-6 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700">
            Filtrar
        </button>
        @if(request()->hasAny(['search', 'filter']))
            <a href="{{ route('admin.inventory.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                Limpiar
            </a>
        @endif
    </form>
</div>

<!-- Inventory Table -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Producto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">SKU</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stock Actual</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stock Mínimo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actualizar Stock</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($products as $product)
                <tr class="hover:bg-gray-50 {{ $product->stock <= 0 ? 'bg-red-50' : ($product->isLowStock() ? 'bg-yellow-50' : '') }}">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-gray-100 rounded-lg overflow-hidden mr-3 flex-shrink-0">
                                @if($product->image)
                                    <img src="{{ Storage::url($product->image) }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">{{ $product->name }}</p>
                                <p class="text-sm text-gray-500">{{ $product->category->name ?? '-' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $product->sku }}</td>
                    <td class="px-6 py-4">
                        <span class="text-xl font-bold {{ $product->stock <= 0 ? 'text-red-600' : ($product->isLowStock() ? 'text-yellow-600' : 'text-green-600') }}">
                            {{ $product->stock }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $product->min_stock }}</td>
                    <td class="px-6 py-4">
                        @if($product->stock <= 0)
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Sin Stock</span>
                        @elseif($product->isLowStock())
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Stock Bajo</span>
                        @else
                            <span class="px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">OK</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <form action="{{ route('admin.inventory.update', $product) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="action" class="px-2 py-1 border border-gray-300 rounded text-sm">
                                <option value="set">Establecer</option>
                                <option value="add">Agregar</option>
                                <option value="subtract">Restar</option>
                            </select>
                            <input type="number" name="stock" value="0" min="0" 
                                   class="w-20 px-2 py-1 border border-gray-300 rounded text-sm">
                            <button type="submit" class="px-3 py-1 bg-pink-600 text-white rounded text-sm hover:bg-pink-700">
                                OK
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                        No se encontraron productos
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($products->hasPages())
    <div class="px-6 py-4 border-t">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection
