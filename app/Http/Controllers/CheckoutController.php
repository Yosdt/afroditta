<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = auth()->user()->cart;
        
        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        $cart->load('items.product');

        return view('checkout.index', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|max:255',
            'shipping_city' => 'required|string|max:100',
            'shipping_phone' => 'required|string|max:20',
            'payment_method' => 'required|in:efectivo,transferencia,tarjeta',
            'notes' => 'nullable|string|max:500',
        ]);

        $cart = auth()->user()->cart;

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        $cart->load('items.product');

        // Verificar stock
        foreach ($cart->items as $item) {
            if ($item->product->stock < $item->quantity) {
                return back()->with('error', "No hay suficiente stock de {$item->product->name}.");
            }
        }

        try {
            DB::beginTransaction();

            $subtotal = $cart->getTotal();
            $tax = 0; // Puedes agregar impuestos si es necesario
            $shipping = 0; // Puedes agregar costo de envío
            $total = $subtotal + $tax + $shipping;

            // Crear orden
            $order = Order::create([
                'user_id' => auth()->id(),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping' => $shipping,
                'total' => $total,
                'shipping_address' => $request->shipping_address,
                'shipping_city' => $request->shipping_city,
                'shipping_phone' => $request->shipping_phone,
                'payment_method' => $request->payment_method,
                'notes' => $request->notes,
            ]);

            // Crear items de la orden y actualizar stock
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'cost_price' => $item->product->cost_price,
                    'subtotal' => $item->getSubtotal(),
                ]);

                // Reducir stock
                $item->product->decrement('stock', $item->quantity);
            }

            // Vaciar carrito
            $cart->clear();

            // Actualizar datos del usuario si no los tiene
            $user = auth()->user();
            if (empty($user->phone)) {
                $user->update([
                    'phone' => $request->shipping_phone,
                    'address' => $request->shipping_address,
                    'city' => $request->shipping_city,
                ]);
            }

            DB::commit();

            return redirect()->route('orders.show', $order)->with('success', '¡Pedido realizado con éxito!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al procesar el pedido. Intenta nuevamente.');
        }
    }
}
