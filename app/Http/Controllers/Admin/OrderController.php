<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::withCount('items')->with('user');

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        if ($search = $request->get('q')) {
            $query->where(fn ($q) => $q->where('order_number', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('full_name', 'like', "%{$search}%"));
        }
        if ($from = $request->get('from')) {
            $query->whereDate('placed_at', '>=', $from);
        }
        if ($to = $request->get('to')) {
            $query->whereDate('placed_at', '<=', $to);
        }

        $orders = $query->latest()->paginate(20)->withQueryString();
        $counts = [
            'all' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
            'refunded' => Order::where('status', 'refunded')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'counts'));
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'user']);
        $timeline = ['pending', 'processing', 'shipped', 'delivered'];
        return view('admin.orders.show', compact('order', 'timeline'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,processing,shipped,delivered,cancelled,refunded'],
            'tracking_number' => ['nullable', 'string', 'max:80'],
            'admin_notes' => ['nullable', 'string'],
        ]);
        $order->update($data);
        return back()->with('success', 'Order updated.');
    }

    public function invoice(Order $order): View
    {
        $order->load('items');
        return view('admin.orders.invoice', compact('order'));
    }
}
