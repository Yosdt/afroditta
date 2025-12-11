<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));

        $orders = Order::whereBetween('created_at', [$startDate, Carbon::parse($endDate)->endOfDay()])
            ->where('status', '!=', 'cancelado');

        $totalSales = $orders->sum('total');
        $totalOrders = $orders->count();
        $averageOrder = $totalOrders > 0 ? $totalSales / $totalOrders : 0;

        // Ganancias
        $ordersWithItems = Order::whereBetween('created_at', [$startDate, Carbon::parse($endDate)->endOfDay()])
            ->where('status', '!=', 'cancelado')
            ->with('items')
            ->get();

        $totalProfit = $ordersWithItems->sum(function ($order) {
            return $order->getProfit();
        });

        // Ventas por día
        $salesByDay = Order::whereBetween('created_at', [$startDate, Carbon::parse($endDate)->endOfDay()])
            ->where('status', '!=', 'cancelado')
            ->selectRaw('DATE(created_at) as date, SUM(total) as total, COUNT(*) as orders')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Ventas por categoría
        $salesByCategory = OrderItem::join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$startDate, Carbon::parse($endDate)->endOfDay()])
            ->where('orders.status', '!=', 'cancelado')
            ->selectRaw('categories.name, SUM(order_items.subtotal) as total')
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('total', 'desc')
            ->get();

        // Métodos de pago
        $paymentMethods = Order::whereBetween('created_at', [$startDate, Carbon::parse($endDate)->endOfDay()])
            ->where('status', '!=', 'cancelado')
            ->selectRaw('payment_method, COUNT(*) as count, SUM(total) as total')
            ->groupBy('payment_method')
            ->get();

        return view('admin.reports.sales', compact(
            'startDate',
            'endDate',
            'totalSales',
            'totalOrders',
            'averageOrder',
            'totalProfit',
            'salesByDay',
            'salesByCategory',
            'paymentMethods'
        ));
    }

    public function products(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));

        // Productos más vendidos
        $topProducts = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$startDate, Carbon::parse($endDate)->endOfDay()])
            ->where('orders.status', '!=', 'cancelado')
            ->selectRaw('order_items.product_id, order_items.product_name, SUM(order_items.quantity) as total_quantity, SUM(order_items.subtotal) as total_revenue')
            ->groupBy('order_items.product_id', 'order_items.product_name')
            ->orderBy('total_quantity', 'desc')
            ->take(20)
            ->get();

        // Productos con más ganancias
        $mostProfitable = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$startDate, Carbon::parse($endDate)->endOfDay()])
            ->where('orders.status', '!=', 'cancelado')
            ->selectRaw('order_items.product_id, order_items.product_name, SUM((order_items.price - order_items.cost_price) * order_items.quantity) as profit')
            ->groupBy('order_items.product_id', 'order_items.product_name')
            ->orderBy('profit', 'desc')
            ->take(20)
            ->get();

        return view('admin.reports.products', compact(
            'startDate',
            'endDate',
            'topProducts',
            'mostProfitable'
        ));
    }
}
