<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class AdminSettingController extends Controller
{
    public function index()
    {
        $settings = [
            'store_name' => Setting::getValue('store_name', 'BarnaStore'),
            'store_email' => Setting::getValue('store_email', ''),
            'store_phone' => Setting::getValue('store_phone', ''),
            'store_address' => Setting::getValue('store_address', ''),
            'store_logo' => Setting::getValue('store_logo', ''),
            'shipping_fee' => Setting::getValue('shipping_fee', '5.99'),
            'free_shipping_min' => Setting::getValue('free_shipping_min', '50'),
            'currency' => Setting::getValue('currency', 'USD'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'store_email' => 'required|email',
            'store_phone' => 'nullable|string|max:20',
            'store_address' => 'nullable|string',
            'shipping_fee' => 'required|numeric|min:0',
            'free_shipping_min' => 'required|numeric|min:0',
            'currency' => 'required|string|max:10',
            'store_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        if ($request->hasFile('store_logo')) {
            $validated['store_logo'] = $request->file('store_logo')->store('settings', 'public');
        }

        foreach ($validated as $key => $value) {
            if ($key !== 'store_logo' || !empty($value)) {
                Setting::setValue($key, $value);
            }
        }

        return back()->with('success', 'Settings updated successfully.');
    }
}
