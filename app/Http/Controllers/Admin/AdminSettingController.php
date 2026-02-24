<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class AdminSettingController extends Controller
{
    public function index()
    {
        return view('admin.settings.index', [
            'settings' => [
                'membership_price' => Setting::getValue('membership_price'),
                'tax_percentage' => Setting::getValue('tax_percentage'),
                'membership_duration_days' => Setting::getValue('membership_duration_days'),
                'membership_currency' => Setting::getValue('membership_currency'),
                'site_name' => Setting::getValue('site_name'),
            ]
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'membership_price' => 'required|numeric|min:0',
            'tax_percentage' => 'required|numeric|min:0|max:100',
            'membership_duration_days' => 'required|integer|min:1',
            'membership_currency' => 'required|string|max:10',
            'site_name' => 'required',
        ]);

        foreach ($request->except('_token') as $key => $value) {
            Setting::set($key, $value);
        }

        return back()->with('success', 'Settings updated successfully.');
    }
}
