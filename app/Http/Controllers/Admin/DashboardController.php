<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): View
    {
        $validOrders = Order::whereNotIn('status', ['cancelled', 'refunded']);
        $revenue = (float) (clone $validOrders)->sum('total');
        $orderCount = (clone $validOrders)->count();
        $avgOrder = $orderCount ? $revenue / $orderCount : 0;

        $thirtyDaysAgo = now()->subDays(29)->startOfDay();
        $daily = (clone $validOrders)
            ->where('placed_at', '>=', $thirtyDaysAgo)
            ->selectRaw('DATE(placed_at) as day, SUM(total) as revenue, COUNT(*) as orders')
            ->groupBy('day')->orderBy('day')->get()->keyBy('day');

        $chart = [];
        for ($i = 29; $i >= 0; $i--) {
            $day = now()->subDays($i)->toDateString();
            $chart[] = [
                'day' => $day,
                'label' => now()->subDays($i)->format('d M'),
                'revenue' => (float) ($daily[$day]->revenue ?? 0),
                'orders' => (int) ($daily[$day]->orders ?? 0),
            ];
        }

        $statusCounts = Order::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')->pluck('total', 'status')->all();

        $recentOrders = Order::withCount('items')->latest()->limit(8)->get();

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereNotIn('orders.status', ['cancelled', 'refunded'])
            ->select('order_items.product_name', 'order_items.product_slug', 'order_items.image',
                DB::raw('SUM(order_items.quantity) as units_sold'),
                DB::raw('SUM(order_items.line_total) as revenue'))
            ->groupBy('order_items.product_name', 'order_items.product_slug', 'order_items.image')
            ->orderByDesc('units_sold')->limit(6)->get();

        $lowStock = ProductVariant::with(['product.images', 'product.brand'])
            ->where('is_active', true)->where('stock', '<=', 5)
            ->orderBy('stock')->limit(8)->get();

        $categorySales = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->whereNotIn('orders.status', ['cancelled', 'refunded'])
            ->select('categories.name', DB::raw('SUM(order_items.line_total) as revenue'), DB::raw('SUM(order_items.quantity) as units'))
            ->groupBy('categories.name')->orderByDesc('revenue')->limit(6)->get();

        $stats = [
            'revenue' => $revenue,
            'orders' => $orderCount,
            'products' => Product::count(),
            'customers' => User::where('is_admin', false)->count(),
            'avg_order' => $avgOrder,
            'revenue_change' => $this->percentageChange($chart, 'revenue'),
            'orders_change' => $this->percentageChange($chart, 'orders'),
            'low_stock_count' => ProductVariant::where('is_active', true)->where('stock', '<=', 5)->count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'categories' => Category::count(),
        ];

        return view('admin.dashboard', compact(
            'stats', 'chart', 'statusCounts', 'recentOrders', 'topProducts', 'lowStock', 'categorySales'
        ));
    }

    private function percentageChange(array $chart, string $field): float
    {
        $current = array_sum(array_column(array_slice($chart, -7), $field));
        $previous = array_sum(array_column(array_slice($chart, -14, 7), $field));
        if ($previous <= 0) {
            return $current > 0 ? 100 : 0;
        }
        return round((($current - $previous) / $previous) * 100, 1);
    }
}
