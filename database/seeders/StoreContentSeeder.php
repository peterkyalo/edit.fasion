<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Coupon;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class StoreContentSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'store_name' => 'EDIT.',
            'promo_bar_text' => 'FREE DELIVERY ON ORDERS OVER KSh 5,000  ·  PAY WITH M-PESA  ·  USE CODE EDIT20 FOR 20% OFF',
            'free_shipping_threshold' => '5000',
            'standard_shipping' => '350',
            'express_shipping' => '750',
            'contact_email' => 'hello@editfashion.com',
            'contact_phone' => '+254 700 123 456',
            'currency' => 'KES',
            'mpesa_mode' => 'demo',
            'mpesa_env' => 'sandbox',
            'mpesa_shortcode' => '174379',
            'mpesa_transaction_type' => 'CustomerPayBillOnline',
            'mpesa_callback_url' => '',
            'mpesa_consumer_key' => '',
            'mpesa_consumer_secret' => '',
            'mpesa_passkey' => '',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $banners = [
            [
                'title' => 'THE NEW SEASON EDIT',
                'subtitle' => 'Fresh fits, standout prints and the pieces everyone is talking about.',
                'cta_text' => 'SHOP WOMEN',
                'cta_link' => '/women',
                'image' => 'images/banners/hero-women.jpg',
                'position' => 'hero_women',
                'sort_order' => 1,
            ],
            [
                'title' => 'BUILT FOR EVERY DAY',
                'subtitle' => 'Sharp tailoring, heavyweight basics and denim that gets better with wear.',
                'cta_text' => 'SHOP MEN',
                'cta_link' => '/men',
                'image' => 'images/banners/hero-men.jpg',
                'position' => 'hero_men',
                'sort_order' => 2,
            ],
            [
                'title' => 'NEW IN, ALL WEEK',
                'subtitle' => 'The latest drops landed. Be first to wear them.',
                'cta_text' => 'SHOP NEW IN',
                'cta_link' => '/new-in',
                'image' => 'images/banners/editorial-new.jpg',
                'position' => 'editorial_1',
                'sort_order' => 3,
            ],
            [
                'title' => 'UP TO 30% OFF',
                'subtitle' => 'Your favourite styles, now for less. While stocks last.',
                'cta_text' => 'SHOP SALE',
                'cta_link' => '/sale',
                'image' => 'images/banners/editorial-sale.jpg',
                'position' => 'editorial_2',
                'sort_order' => 4,
            ],
        ];

        foreach ($banners as $b) {
            Banner::updateOrCreate(['position' => $b['position']], $b + ['is_active' => true]);
        }

        Coupon::updateOrCreate(['code' => 'EDIT20'], [
            'type' => 'percent', 'value' => 20, 'min_amount' => 5000,
            'max_uses' => null, 'used_count' => 12, 'expires_at' => now()->addMonths(6), 'is_active' => true,
        ]);
        Coupon::updateOrCreate(['code' => 'SAVE10'], [
            'type' => 'fixed', 'value' => 1000, 'min_amount' => 9000,
            'max_uses' => 500, 'used_count' => 38, 'expires_at' => now()->addMonths(3), 'is_active' => true,
        ]);
        Coupon::updateOrCreate(['code' => 'STUDENT15'], [
            'type' => 'percent', 'value' => 15, 'min_amount' => 0,
            'max_uses' => 1000, 'used_count' => 145, 'expires_at' => now()->addYear(), 'is_active' => true,
        ]);
    }
}
