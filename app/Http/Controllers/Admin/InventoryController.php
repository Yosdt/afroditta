<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('filter')) {
            switch ($request->filter) {
                case 'low':
                    $query->lowStock()->where('stock', '>', 0);
                    break;
                case 'out':
                    $query->where('stock', '<=', 0);
                    break;
                case 'ok':
                    $query->whereColumn('stock', '>', 'min_stock');
                    break;
            }
        }

        $products = $query->orderBy('stock', 'asc')->paginate(20)->withQueryString();

        // Estadísticas
        $totalProducts = Product::count();
        $lowStockCount = Product::lowStock()->where('stock', '>', 0)->count();
        $outOfStockCount = Product::where('stock', '<=', 0)->count();
        $totalValue = Product::selectRaw('SUM(stock * cost_price) as value')->value('value') ?? 0;

        return view('admin.inventory.index', compact(
            'products',
            'totalProducts',
            'lowStockCount',
            'outOfStockCount',
            'totalValue'
        ));
    }

    public function updateStock(Request $request, Product $product)
    {
        $request->validate([
            'stock' => 'required|integer|min:0',
            'action' => 'required|in:set,add,subtract',
        ]);

        $currentStock = $product->stock;

        switch ($request->action) {
            case 'set':
                $newStock = $request->stock;
                break;
            case 'add':
                $newStock = $currentStock + $request->stock;
                break;
            case 'subtract':
                $newStock = max(0, $currentStock - $request->stock);
                break;
            default:
                $newStock = $currentStock;
        }

        $product->update(['stock' => $newStock]);

        return back()->with('success', "Stock actualizado: {$currentStock} → {$newStock}");
    }

    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.stock' => 'required|integer|min:0',
        ]);

        foreach ($request->products as $productData) {
            Product::where('id', $productData['id'])->update(['stock' => $productData['stock']]);
        }

        return back()->with('success', 'Stock actualizado para ' . count($request->products) . ' productos.');
    }
}
