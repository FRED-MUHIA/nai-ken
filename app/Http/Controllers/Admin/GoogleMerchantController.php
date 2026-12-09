<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class GoogleMerchantController extends Controller
{
    public function edit()
    {
        $settings = SiteSetting::map();

        return view('admin.google-merchant.edit', [
            'settings' => $settings,
            'feedUrl' => rtrim((string) config('seo.site_url'), '/') . route('feeds.google-merchant', [], false),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'google_merchant_id' => ['nullable', 'string', 'max:40'],
            'google_site_verification' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['google_merchant_enabled'] = $request->boolean('google_merchant_enabled') ? '1' : '0';
        SiteSetting::setValues($validated);

        return back()->with('status', 'Google Merchant settings saved.');
    }
}
