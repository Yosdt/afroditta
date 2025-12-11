<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Estadísticas generales
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalCustomers = User::where('role', 'cliente')->count();
        
        // Ventas del mes actual
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();
        
        $monthlyOrders = Order::whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->where('status', '!=', 'cancelado');
        
        $monthlySales = $monthlyOrders->sum('total');
        $monthlyOrdersCount = $monthlyOrders->count();
        
        // Ganancias del mes (ventas - costos)
        $monthlyProfit = Order::whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->where('status', '!=', 'cancelado')
            ->with('items')
            ->get()
            ->sum(function ($order) {
                return $order->getProfit();
            });

        // Ventas de hoy
        $todaySales = Order::whereDate('created_at', Carbon::today())
            ->where('status', '!=', 'cancelado')
            ->sum('total');

        // Pedidos pendientes
        $pendingOrders = Order::where('status', 'pendiente')->count();

        // Productos con bajo stock
        $lowStockProducts = Product::lowStock()->active()->take(5)->get();

        // Últimos pedidos
        $recentOrders = Order::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Productos más vendidos
        $topProducts = Product::withCount(['orderItems as total_sold' => function ($query) {
            $query->select(\DB::raw('COALESCE(SUM(quantity), 0)'));
        }])
            ->orderBy('total_sold', 'desc')
            ->take(5)
            ->get();

        // Ventas por día (últimos 7 días)
        $salesByDay = Order::where('status', '!=', 'cancelado')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->selectRaw('DATE(created_at) as date, SUM(total) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalCustomers',
            'monthlySales',
            'monthlyOrdersCount',
            'monthlyProfit',
            'todaySales',
            'pendingOrders',
            'lowStockProducts',
            'recentOrders',
            'topProducts',
            'salesByDay'
        ));
    }
}
