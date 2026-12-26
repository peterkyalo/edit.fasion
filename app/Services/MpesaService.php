<?php

namespace App\Services;

use App\Models\MpesaPayment;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MpesaService
{
    public function __construct(private OrderFulfillmentService $fulfillment) {}

    public static function normalizePhone(string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (preg_match('/^0(7\d{8})$/', $digits, $m)) {
            return '254' . $m[1];
        }
        if (preg_match('/^254(7\d{8})$/', $digits)) {
            return $digits;
        }
        return null;
    }

    public function isLive(): bool
    {
        return setting('mpesa_mode', 'demo') === 'live'
            && filled(setting('mpesa_consumer_key'))
            && filled(setting('mpesa_consumer_secret'))
            && filled(setting('mpesa_passkey'));
    }

    public function initiate(Order $order, string $phone, ?int $cartId = null): MpesaPayment
    {
        $normalized = self::normalizePhone($phone);
        if (! $normalized) {
            throw new RuntimeException('Enter a valid Kenyan M-Pesa number, for example 0712 345 678.');
        }

        $amount = (int) round((float) $order->total);
        if ($amount < 1) {
            throw new RuntimeException('The order amount is too small for an M-Pesa payment.');
        }

        if (! $this->isLive()) {
            return MpesaPayment::create([
                'order_id' => $order->id,
                'checkout_request_id' => 'DEMO-' . Str::upper(Str::random(10)),
                'phone' => $normalized,
                'amount' => $amount,
                'mode' => 'demo',
                'status' => 'pending',
                'payload' => ['cart_id' => $cartId],
            ]);
        }

        $token = $this->accessToken();
        $timestamp = now()->format('YmdHis');
        $shortcode = (string) setting('mpesa_shortcode', '174379');
        $password = base64_encode($shortcode . setting('mpesa_passkey') . $timestamp);
        $callbackUrl = filled(setting('mpesa_callback_url'))
            ? (string) setting('mpesa_callback_url')
            : route('mpesa.callback');
        $transactionType = (string) setting('mpesa_transaction_type', 'CustomerPayBillOnline');

        $response = Http::withToken($token)->timeout(20)->post($this->baseUrl() . '/mpesa/stkpush/v1/processrequest', [
            'BusinessShortCode' => $shortcode,
            'Password' => $password,
            'Timestamp' => $timestamp,
            'TransactionType' => $transactionType,
            'Amount' => $amount,
            'PartyA' => $normalized,
            'PartyB' => $shortcode,
            'PhoneNumber' => $normalized,
            'CallBackURL' => $callbackUrl,
            'AccountReference' => $order->order_number,
            'TransactionDesc' => 'EDIT. Fashion Order ' . $order->order_number,
        ]);

        $body = $response->json() ?? [];
        if (! $response->successful() || ($body['ResponseCode'] ?? '1') !== '0') {
            throw new RuntimeException(
                $body['errorMessage'] ?? $body['ResponseDescription'] ?? 'M-Pesa could not start the payment request. Please try again.'
            );
        }

        return MpesaPayment::create([
            'order_id' => $order->id,
            'checkout_request_id' => $body['CheckoutRequestID'] ?? null,
            'merchant_request_id' => $body['MerchantRequestID'] ?? null,
            'phone' => $normalized,
            'amount' => $amount,
            'mode' => 'live',
            'status' => 'pending',
            'payload' => ['cart_id' => $cartId],
        ]);
    }

    /** Process a Safaricom Daraja STK Push callback (or demo equivalent). */
    public function handleCallback(array $payload): bool
    {
        $stk = $payload['Body']['stkCallback'] ?? null;
        if (! is_array($stk) || empty($stk['CheckoutRequestID'])) {
            return false;
        }

        $payment = MpesaPayment::where('checkout_request_id', $stk['CheckoutRequestID'])->first();
        if (! $payment) {
            return false;
        }

        $code = (string) ($stk['ResultCode'] ?? '1');
        $items = collect($stk['CallbackMetadata']['Item'] ?? [])->keyBy('Name');
        $receipt = $items->get('MpesaReceiptNumber')['Value'] ?? null;

        $payment->update([
            'status' => $code === '0' ? 'success' : ($code === '1032' ? 'cancelled' : 'failed'),
            'result_code' => $code,
            'result_desc' => $stk['ResultDesc'] ?? null,
            'mpesa_receipt_number' => $receipt,
            'payload' => array_merge((array) $payment->payload, ['callback' => $payload]),
        ]);

        if ($code === '0') {
            $this->fulfillment->fulfill($payment->order, $payment->payload['cart_id'] ?? null, 'processing');
        }

        return true;
    }

    /** Complete a simulated STK Push in demo mode. */
    public function simulateSuccess(MpesaPayment $payment): array
    {
        if ($payment->mode !== 'demo' || $payment->status !== 'pending') {
            return ['status' => $payment->status, 'mpesa_receipt_number' => $payment->mpesa_receipt_number];
        }

        $receipt = 'QK' . Str::upper(Str::random(8));
        $this->handleCallback([
            'Body' => ['stkCallback' => [
                'MerchantRequestID' => 'DEMO-MERCHANT-' . $payment->id,
                'CheckoutRequestID' => $payment->checkout_request_id,
                'ResultCode' => 0,
                'ResultDesc' => 'The service request is processed successfully.',
                'CallbackMetadata' => ['Item' => [
                    ['Name' => 'Amount', 'Value' => (float) $payment->amount],
                    ['Name' => 'MpesaReceiptNumber', 'Value' => $receipt],
                    ['Name' => 'PhoneNumber', 'Value' => (int) $payment->phone],
                ]],
            ]],
        ]);

        return $payment->fresh()->only(['status', 'mpesa_receipt_number']);
    }

    /** Fallback polling for live requests if Daraja's callback is delayed. */
    public function queryStatus(MpesaPayment $payment): MpesaPayment
    {
        if ($payment->mode !== 'live' || $payment->status !== 'pending' || ! $this->isLive()) {
            return $payment;
        }

        $token = $this->accessToken();
        $timestamp = now()->format('YmdHis');
        $shortcode = (string) setting('mpesa_shortcode', '174379');

        $response = Http::withToken($token)->timeout(15)->post($this->baseUrl() . '/mpesa/stkpushquery/v1/query', [
            'BusinessShortCode' => $shortcode,
            'Password' => base64_encode($shortcode . setting('mpesa_passkey') . $timestamp),
            'Timestamp' => $timestamp,
            'CheckoutRequestID' => $payment->checkout_request_id,
        ]);

        $body = $response->json() ?? [];
        if (array_key_exists('ResultCode', $body)) {
            $this->handleCallback([
                'Body' => ['stkCallback' => [
                    'CheckoutRequestID' => $payment->checkout_request_id,
                    'ResultCode' => (int) $body['ResultCode'],
                    'ResultDesc' => $body['ResultDesc'] ?? '',
                    'CallbackMetadata' => $body['CallbackMetadata'] ?? null,
                ]],
            ]);
        }

        return $payment->fresh();
    }

    private function baseUrl(): string
    {
        return setting('mpesa_env', 'sandbox') === 'live'
            ? 'https://api.safaricom.co.ke'
            : 'https://sandbox.safaricom.co.ke';
    }

    private function accessToken(): string
    {
        $response = Http::withBasicAuth((string) setting('mpesa_consumer_key'), (string) setting('mpesa_consumer_secret'))
            ->timeout(15)
            ->get($this->baseUrl() . '/oauth/v1/generate?grant_type=client_credentials');

        $token = $response->json('access_token');
        if (! $response->successful() || ! $token) {
            throw new RuntimeException('M-Pesa authentication failed. Check your Daraja consumer key and secret.');
        }

        return $token;
    }
}
