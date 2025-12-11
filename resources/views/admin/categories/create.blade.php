@extends('layouts.admin')

@section('title', 'Nueva Categoría')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.categories.index') }}" class="text-pink-600 hover:text-pink-800 font-semibold">
        ← Volver a categorías
    </a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Nueva Categoría</h1>
</div>

<form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="max-w-2xl">
    @csrf
    <div class="bg-white rounded-xl shadow-sm p-6 space-y-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-300 focus:border-pink-500">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
            <textarea name="description" rows="3"
                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-300 focus:border-pink-500">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Imagen</label>
            <input type="file" name="image" accept="image/*"
                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-300 focus:border-pink-500">
        </div>

        <div>
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" checked
                       class="rounded border-gray-300 text-pink-600 focus:ring-pink-500">
                <span class="ml-2 text-gray-700">Categoría activa</span>
            </label>
        </div>

        <button type="submit" class="w-full bg-pink-600 text-white py-3 rounded-lg font-semibold hover:bg-pink-700 transition">
            Crear Categoría
        </button>
    </div>
</form>
@endsection
