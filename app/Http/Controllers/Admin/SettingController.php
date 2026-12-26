<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = Setting::pluck('value', 'key')->all();
        return view('admin.settings.index', compact('settings'));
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
            'mpesa_mode' => ['required', 'in:demo,live'],
            'mpesa_env' => ['required', 'in:sandbox,live'],
            'mpesa_shortcode' => ['nullable', 'string', 'max:30'],
            'mpesa_consumer_key' => ['nullable', 'string', 'max:255'],
            'mpesa_consumer_secret' => ['nullable', 'string', 'max:255'],
            'mpesa_passkey' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }

        return back()->with('success', 'Store settings saved.');
    }
}
