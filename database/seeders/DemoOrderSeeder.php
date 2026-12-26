<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoOrderSeeder extends Seeder
{
    public function run(): void
    {
        if (Order::count() > 0) {
            return;
        }

        $products = Product::active()->with(['images', 'brand', 'variants'])->get();
        $customers = User::where('is_admin', false)->get();
        if ($products->isEmpty() || $customers->isEmpty()) {
            return;
        }

        $cities = [
            ['Nairobi', '00100'], ['Mombasa', '80100'], ['Kisumu', '40100'], ['Nakuru', '20100'],
            ['Eldoret', '30100'], ['Thika', '01000'], ['Nyeri', '10100'], ['Machakos', '90100'],
        ];
        $statuses = ['delivered', 'delivered', 'delivered', 'shipped', 'processing', 'pending'];

        for ($i = 0; $i < 46; $i++) {
            $customer = $customers[$i % $customers->count()];
            [$city, $postcode] = $cities[$i % count($cities)];
            $placedAt = now()->subDays(rand(0, 29))->subHours(rand(0, 20));
            $status = $placedAt->greaterThan(now()->subDays(3))
                ? $statuses[array_rand(array_slice($statuses, 3))]
                : $statuses[array_rand($statuses)];

            $subtotal = 0;
            $lines = [];
            $count = rand(1, 3);
            for ($j = 0; $j < $count; $j++) {
                $product = $products[($i * 3 + $j * 7) % $products->count()];
                $variant = $product->variants->random();
                $qty = rand(1, 2);
                $lineTotal = (float) $product->price * $qty;
                $subtotal += $lineTotal;
                $lines[] = [
                    'product_id' => $product->id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $product->name,
                    'brand_name' => $product->brand->name,
                    'product_slug' => $product->slug,
                    'image' => $product->image_url,
                    'size' => $variant->size,
                    'colour' => $product->colour,
                    'price' => $product->price,
                    'quantity' => $qty,
                    'line_total' => $lineTotal,
                ];
            }

            $discount = $i % 5 === 0 ? round($subtotal * 0.15, 2) : 0;
            $shipping = ($subtotal - $discount) >= 5000 ? 0 : 350;

            $order = Order::create([
                'order_number' => 'ED-' . date('y') . '-' . str_pad((string) (10000 + $i), 6, '0', STR_PAD_LEFT),
                'user_id' => $customer->id,
                'email' => $customer->email,
                'full_name' => $customer->name,
                'phone' => $customer->phone,
                'shipping_address' => [
                    'line1' => (10 + $i) . ' Kimathi Street',
                    'line2' => null,
                    'city' => $city,
                    'state' => '',
                    'postcode' => $postcode,
                    'country' => 'Kenya',
                ],
                'delivery_method' => $i % 6 === 0 ? 'express' : 'standard',
                'payment_method' => $i % 5 === 0 ? 'cod' : 'mpesa',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping' => $shipping,
                'total' => $subtotal - $discount + $shipping,
                'coupon_code' => $discount > 0 ? 'STUDENT15' : null,
                'status' => $status,
                'tracking_number' => in_array($status, ['shipped', 'delivered']) ? 'TRK' . (884200 + $i) : null,
                'placed_at' => $placedAt,
                'created_at' => $placedAt,
                'updated_at' => $placedAt,
            ]);

            foreach ($lines as $line) {
                $order->items()->create($line);
            }
        }
    }
}
