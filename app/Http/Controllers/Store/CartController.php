<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function index(): View
    {
        $cart = $this->cartService->get();
        return view('store.bag', compact('cart'));
    }

    public function add(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'size' => ['nullable', 'string', 'max:20'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $item = $this->cartService->add(
            (int) $data['product_id'],
            $data['size'] ?? null,
            (int) ($data['quantity'] ?? 1)
        );
        $cart = $this->cartService->get();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Added to your bag',
                'count' => $cart->count(),
                'subtotal' => money($cart->subtotal()),
                'drawer' => view('store.partials.cart-drawer', compact('cart'))->render(),
            ]);
        }

        return redirect()->route('bag.index')->with('success', 'Added to your bag.');
    }

    public function update(Request $request, int $item): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:20']]);
        $this->cartService->update($item, (int) $data['quantity']);
        $cart = $this->cartService->get();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'count' => $cart->count(),
                'subtotal' => money($cart->subtotal()),
                'drawer' => view('store.partials.cart-drawer', compact('cart'))->render(),
            ]);
        }
        return redirect()->route('bag.index');
    }

    public function remove(Request $request, int $item): JsonResponse|RedirectResponse
    {
        $this->cartService->remove($item);
        $cart = $this->cartService->get();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'count' => $cart->count(),
                'subtotal' => money($cart->subtotal()),
                'drawer' => view('store.partials.cart-drawer', compact('cart'))->render(),
            ]);
        }
        return redirect()->route('bag.index')->with('success', 'Item removed from your bag.');
    }

    public function applyCoupon(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:40']]);
        $result = $this->cartService->applyCoupon($data['code']);

        if ($request->expectsJson()) {
            $cart = $this->cartService->get();
            return response()->json($result + [
                'summary' => view('store.partials.cart-summary', compact('cart'))->render(),
            ], $result['success'] ? 200 : 422);
        }
        return redirect()->route('bag.index')->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    public function removeCoupon(Request $request): JsonResponse|RedirectResponse
    {
        $this->cartService->removeCoupon();
        if ($request->expectsJson()) {
            $cart = $this->cartService->get();
            return response()->json([
                'success' => true,
                'summary' => view('store.partials.cart-summary', compact('cart'))->render(),
            ]);
        }
        return redirect()->route('bag.index');
    }
}
