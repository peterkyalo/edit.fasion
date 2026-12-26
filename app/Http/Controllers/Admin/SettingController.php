<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = Setting::pluck('value', 'key')->all();
        return view('admin.settings.index', compact('settings'));
    }

    public function mpesa(): View
    {
        $settings = Setting::pluck('value', 'key')->all();
        return view('admin.settings.mpesa', compact('settings'));
    }

    public function updateMpesa(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'mpesa_mode' => ['required', 'in:demo,live'],
            'mpesa_env' => ['required', 'in:sandbox,live'],
            'mpesa_shortcode' => ['nullable', 'string', 'max:30'],
            'mpesa_transaction_type' => ['required', 'in:CustomerPayBillOnline,CustomerBuyGoodsOnline'],
            'mpesa_callback_url' => ['nullable', 'url', 'max:255'],
            'mpesa_consumer_key' => ['nullable', 'string', 'max:255'],
            'mpesa_consumer_secret' => ['nullable', 'string', 'max:255'],
            'mpesa_passkey' => ['nullable', 'string', 'max:255'],
        ]);

        if ($data['mpesa_mode'] === 'live') {
            $saved = Setting::whereIn('key', ['mpesa_consumer_key', 'mpesa_consumer_secret', 'mpesa_passkey'])
                ->pluck('value', 'key');
            $missing = [];
            foreach (['mpesa_consumer_key', 'mpesa_consumer_secret', 'mpesa_passkey'] as $key) {
                $value = filled($data[$key]) ? $data[$key] : ($saved[$key] ?? null);
                if (! filled($value)) {
                    $missing[$key] = 'This credential is required in live M-Pesa mode.';
                }
            }
            if (! filled($data['mpesa_shortcode'])) {
                $missing['mpesa_shortcode'] = 'A business shortcode is required in live M-Pesa mode.';
            }
            if ($missing) {
                throw ValidationException::withMessages($missing);
            }
        }

        foreach ($data as $key => $value) {
            if (in_array($key, ['mpesa_consumer_key', 'mpesa_consumer_secret', 'mpesa_passkey'], true) && blank($value)) {
                continue;
            }
            Setting::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }

        return back()->with('success', 'M-Pesa configuration saved.');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'store_name' => ['required', 'string', 'max:100'],
            'promo_bar_text' => ['nullable', 'string', 'max:300'],
            'free_shipping_threshold' => ['required', 'numeric', 'min:0'],
            'standard_shipping' => ['required', 'numeric', 'min:0'],
            'express_shipping' => ['required', 'numeric', 'min:0'],
            'contact_email' => ['required', 'email'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'currency' => ['required', 'in:KES,GBP,USD'],
        ]);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }

        return back()->with('success', 'Store settings saved.');
    }
}
