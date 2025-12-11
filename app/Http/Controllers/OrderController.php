<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()
            ->with('items')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $order->load('items.product', 'user');

        return view('orders.show', compact('order'));
    }

    public function cancel(Order $order)
    {
        // Verificar que el pedido pertenece al usuario
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // Verificar que el pedido puede ser cancelado
        if (!in_array($order->status, ['pendiente', 'procesando'])) {
            return back()->with('error', 'Este pedido no puede ser cancelado porque ya está siendo procesado o ha sido enviado.');
        }

        // Cancelar el pedido
        $order->update(['status' => 'cancelado']);

        // Devolver el stock a los productos
        foreach ($order->items as $item) {
            $product = $item->product;
            $product->increment('stock', $item->quantity);
        }

        return back()->with('success', 'Pedido cancelado exitosamente. El stock ha sido devuelto a los productos.');
    }
}
