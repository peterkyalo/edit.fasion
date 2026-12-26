<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\MpesaPayment;
use App\Models\Order;
use App\Services\MpesaService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class MpesaController extends Controller
{
    public function __construct(private MpesaService $mpesa) {}

    public function show(Request $request, Order $order): View|RedirectResponse
    {
        abort_unless($this->canAccess($request, $order), 404);

        if ($order->status !== 'pending' || $order->payment_method !== 'mpesa') {
            return redirect()->route('order.confirmation', $order->order_number);
        }

        $payment = $order->mpesaPayments()->latest('id')->first();

        return view('store.mpesa-pay', [
            'order' => $order,
            'payment' => $payment,
            'mode' => $this->mpesa->isLive() ? 'live' : 'demo',
        ]);
    }

    public function initiate(Request $request): JsonResponse
    {
        $data = $request->validate([
            'order_number' => ['required', 'string', 'exists:orders,order_number'],
            'phone' => ['required', 'string', 'max:40'],
        ]);

        $order = Order::where('order_number', $data['order_number'])->firstOrFail();
        abort_unless($this->canAccess($request, $order), 404);

        if ($order->status !== 'pending' || $order->payment_method !== 'mpesa') {
            return response()->json([
                'success' => true,
                'status' => $order->status,
                'confirmation_url' => route('order.confirmation', $order->order_number),
            ]);
        }

        try {
            $phone = MpesaService::normalizePhone($data['phone']);
            $existing = $order->mpesaPayments()->where('status', 'pending')->latest('id')->first();
            $payment = ($existing && $existing->phone === $phone)
                ? $existing
                : $this->mpesa->initiate($order, $data['phone'], $request->session()->get('mpesa_cart_id'));

            $request->session()->put('mpesa_pending_order', $order->order_number);

            return response()->json([
                'success' => true,
                'mode' => $payment->mode,
                'checkout_request_id' => $payment->checkout_request_id,
                'phone' => $payment->phone,
                'amount' => money($payment->amount),
                'status' => $payment->status,
                'status_url' => route('mpesa.status', $payment),
                'simulate_url' => route('mpesa.simulate', $payment),
                'confirmation_url' => route('order.confirmation', $order->order_number),
                'message' => $payment->mode === 'demo'
                    ? 'Demo M-Pesa prompt sent. Tap "Confirm Payment (Demo)" to approve it.'
                    : 'STK Push sent to your phone. Enter your M-Pesa PIN to complete payment.',
            ]);
        } catch (RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function status(Request $request, MpesaPayment $payment): JsonResponse
    {
        abort_unless($this->canAccess($request, $payment->order), 404);
        $payment = $this->mpesa->queryStatus($payment);

        return response()->json([
            'status' => $payment->status,
            'result_desc' => $payment->result_desc,
            'mpesa_receipt_number' => $payment->mpesa_receipt_number,
            'confirmation_url' => route('order.confirmation', $payment->order->order_number),
        ]);
    }

    public function simulate(Request $request, MpesaPayment $payment): JsonResponse
    {
        abort_unless($this->canAccess($request, $payment->order), 404);
        abort_unless($payment->mode === 'demo', 403);

        $result = $this->mpesa->simulateSuccess($payment);

        return response()->json([
            'status' => $result['status'],
            'mpesa_receipt_number' => $result['mpesa_receipt_number'] ?? null,
            'confirmation_url' => route('order.confirmation', $payment->order->order_number),
        ]);
    }

    public function callback(Request $request): JsonResponse
    {
        $payload = $request->all();
        Log::info('M-Pesa STK callback', $payload);

        try {
            $this->mpesa->handleCallback($payload);
        } catch (\Throwable $e) {
            Log::error('M-Pesa callback processing failed: ' . $e->getMessage());
        }

        // Daraja requires this acknowledgement even if the callback was duplicate/unmatched.
        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        abort_unless($this->canAccess($request, $order), 404);

        if ($order->status === 'pending' && $order->payment_method === 'mpesa') {
            $order->update(['status' => 'cancelled']);
            $order->mpesaPayments()->where('status', 'pending')
                ->update(['status' => 'cancelled', 'result_desc' => 'Cancelled by customer']);
        }

        $request->session()->forget('mpesa_pending_order');

        return redirect()->route('bag.index')->with('error', 'M-Pesa payment cancelled. Your bag is still waiting for you.');
    }

    private function canAccess(Request $request, Order $order): bool
    {
        return (auth()->id() !== null && $order->user_id === auth()->id())
            || $request->session()->get('last_order_number') === $order->order_number
            || auth()->user()?->is_admin === true;
    }
}
