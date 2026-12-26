<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MpesaPayment extends Model
{
    protected $fillable = [
        'order_id', 'checkout_request_id', 'merchant_request_id', 'phone', 'amount',
        'mode', 'status', 'result_code', 'result_desc', 'mpesa_receipt_number', 'payload',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'payload' => 'array',
        ];
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
