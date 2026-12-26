<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();
        $recentOrders = $user->orders()->withCount('items')->latest()->limit(5)->get();
        $addresses = $user->addresses()->orderByDesc('is_default')->get();
        return view('store.account', compact('user', 'recentOrders', 'addresses'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
        ]);
        auth()->user()->update($data);
        return back()->with('success', 'Your details have been updated.');
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:40'],
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'line1' => ['required', 'string', 'max:255'],
            'line2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'postcode' => ['required', 'string', 'max:30'],
            'country' => ['required', 'string', 'max:80'],
        ]);
        $data['user_id'] = auth()->id();
        if (auth()->user()->addresses()->count() === 0) {
            $data['is_default'] = true;
        }
        Address::create($data);
        return back()->with('success', 'Address saved.');
    }

    public function orders(): View
    {
        $orders = auth()->user()->orders()->with('items')->latest()->paginate(12);
        return view('store.orders', compact('orders'));
    }

    public function order(Order $order): View
    {
        abort_unless((int) $order->user_id === (int) auth()->id() || auth()->user()->is_admin, 404);
        $order->load('items');
        return view('store.order-detail', compact('order'));
    }
}
