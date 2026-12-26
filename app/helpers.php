<?php

if (! function_exists('image_url')) {
    function image_url(?string $path): string
    {
        if (! $path) {
            return asset('images/catalog/p001.jpg');
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }
        if (str_starts_with($path, 'storage/')) {
            return asset($path);
        }
        return asset(ltrim($path, '/'));
    }
}

if (! function_exists('setting')) {
    function setting(string $key, ?string $default = null): ?string
    {
        static $settings = null;
        if ($settings === null) {
            try {
                $settings = \App\Models\Setting::pluck('value', 'key')->all();
            } catch (\Throwable) {
                $settings = [];
            }
        }
        return $settings[$key] ?? $default;
    }
}

if (! function_exists('currency_symbol')) {
    function currency_symbol(): string
    {
        return match (strtoupper((string) setting('currency', 'KES'))) {
            'GBP' => '£',
            'USD' => '$',
            'EUR' => '€',
            default => 'KSh ',
        };
    }
}

if (! function_exists('money')) {
    function money(float|int|string|null $amount): string
    {
        return currency_symbol() . number_format((float) ($amount ?? 0), 2);
    }
}
