<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = auth()->user()->getOrCreateCart();
        $cart->load('items.product');
        
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product)
    {
        $maxQuantity = min($product->stock, 99);
        $request->validate([
            'quantity' => "integer|min:1|max:$maxQuantity",
        ]);

        $quantity = $request->get('quantity', 1);

        if ($product->stock < $quantity) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => "Solo hay {$product->stock} unidades disponibles."], 400);
            }
            return back()->with('error', "Solo hay {$product->stock} unidades disponibles.");
        }

        $cart = auth()->user()->getOrCreateCart();
        
        $cartItem = $cart->items()->where('product_id', $product->id)->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $quantity;
            if ($product->stock < $newQuantity) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['success' => false, 'message' => 'No hay suficiente stock disponible.'], 400);
                }
                return back()->with('error', 'No hay suficiente stock disponible.');
            }
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $product->price,
            ]);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true, 
                'message' => 'Producto agregado al carrito.',
                'cartCount' => $cart->fresh()->getItemCount()
            ]);
        }

        return back()->with('success', 'Producto agregado al carrito.');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $maxQuantity = min($cartItem->product->stock, 99);
        $request->validate([
            'quantity' => "required|integer|min:1|max:$maxQuantity",
        ]);

        if ($cartItem->cart->user_id !== auth()->id()) {
            abort(403);
        }

        if ($cartItem->product->stock < $request->quantity) {
            return back()->with('error', "Solo hay {$cartItem->product->stock} unidades disponibles.");
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Carrito actualizado.');
    }

    public function remove(CartItem $cartItem)
    {
        if ($cartItem->cart->user_id !== auth()->id()) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Producto eliminado del carrito.');
    }

    public function clear()
    {
        $cart = auth()->user()->cart;
        
        if ($cart) {
            $cart->clear();
        }

        return back()->with('success', 'Carrito vaciado.');
    }
}
