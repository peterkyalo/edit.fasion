<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function index(): View|RedirectResponse
    {
        $cart = $this->cartService->get();
        if ($cart->items->isEmpty()) {
            return redirect()->route('bag.index')->with('error', 'Your bag is empty.');
        }
        $defaultAddress = auth()->check()
            ? auth()->user()->addresses()->where('is_default', true)->first()
            : null;

        return view('store.checkout', compact('cart', 'defaultAddress'));
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = $this->cartService->get();
        if ($cart->items->isEmpty()) {
            return redirect()->route('bag.index')->with('error', 'Your bag is empty.');
        }

        $phoneDigits = preg_replace('/\D+/', '', (string) $request->input('phone'));
        $request->merge(['phone' => $phoneDigits ?: null, 'country' => $request->input('country', 'Kenya')]);

        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => [
                Rule::requiredIf($request->input('payment_method') === 'mpesa'),
                'nullable', 'string', 'regex:/^(0|254)7\d{8}$/',
            ],
            'line1' => ['required', 'string', 'max:255'],
            'line2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'postcode' => ['required', 'string', 'max:30'],
            'country' => ['required', 'string', 'max:80'],
            'delivery_method' => ['required', 'in:standard,express'],
            'payment_method' => ['required', 'in:mpesa,card,cod'],
        ], [
            'phone.required' => 'Enter your M-Pesa phone number to receive the payment prompt.',
            'phone.regex' => 'Enter a valid Kenyan mobile number, e.g. 0712 345 678.',
        ]);

        $subtotal = $cart->subtotal();
        $discount = $cart->discount();
        $baseShipping = $cart->shipping();
        $shipping = $data['delivery_method'] === 'express'
            ? max(0, (float) setting('express_shipping', 6.99))
            : $baseShipping;
        $total = max(0, $subtotal - $discount + $shipping);

        foreach ($cart->items as $item) {
            if ($item->variant && $item->quantity > $item->variant->stock) {
                return redirect()->route('bag.index')->with(
                    'error',
                    "Only {$item->variant->stock} left in size {$item->size} of {$item->product->name}. Please update your bag."
                );
            }
        }

        $isMpesa = $data['payment_method'] === 'mpesa';

        $order = DB::transaction(function () use ($cart, $data, $subtotal, $discount, $shipping, $total, $isMpesa) {
            $order = Order::create([
                'order_number' => 'ED-' . date('y') . '-' . strtoupper(\Illuminate\Support\Str::random(6)),
                'user_id' => auth()->id(),
                'email' => $data['email'],
                'full_name' => $data['full_name'],
                'phone' => $data['phone'] ?? null,
                'shipping_address' => [
                    'line1' => $data['line1'],
                    'line2' => $data['line2'] ?? null,
                    'city' => $data['city'],
                    'state' => $data['state'] ?? null,
                    'postcode' => $data['postcode'],
                    'country' => $data['country'],
                ],
                'delivery_method' => $data['delivery_method'],
                'payment_method' => $data['payment_method'],
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping' => $shipping,
                'total' => $total,
                'coupon_code' => $discount > 0 ? $cart->coupon_code : null,
                'status' => $data['payment_method'] === 'card' ? 'processing' : 'pending',
                'placed_at' => now(),
            ]);

            foreach ($cart->items as $item) {
                $product = $item->product;
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_variant_id' => $item->product_variant_id,
                    'product_name' => $product->name,
                    'brand_name' => $product->brand?->name,
                    'product_slug' => $product->slug,
                    'image' => $product->image_url,
                    'size' => $item->size,
                    'colour' => $product->colour,
                    'price' => $product->price,
                    'quantity' => $item->quantity,
                    'line_total' => $item->line_total,
                ]);

                if (! $isMpesa && $item->variant) {
                    $item->variant->decrement('stock', min($item->quantity, max(0, $item->variant->stock)));
                }
            }

            if (! $isMpesa) {
                if ($discount > 0 && $cart->coupon_code) {
                    \App\Models\Coupon::where('code', $cart->coupon_code)->increment('used_count');
                }
                $cart->items()->delete();
                $cart->update(['coupon_code' => null]);
            }

            return $order;
        });

        $request->session()->put('last_order_number', $order->order_number);

        if ($isMpesa) {
            $request->session()->put('mpesa_pending_order', $order->order_number);
            return redirect()->route('mpesa.pay', $order->order_number);
        }

        return redirect()->route('order.confirmation', $order->order_number);
    }

    public function confirmation(Request $request, Order $order): View
    {
        abort_unless(
            $order->user_id === auth()->id()
            || $request->session()->get('last_order_number') === $order->order_number
            || auth()->user()?->is_admin,
            404
        );
        $order->load('items');
        return view('store.order-confirmation', compact('order'));
    }
}
