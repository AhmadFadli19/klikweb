<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    /**
     * Display site settings manager.
     */
    public function index()
    {
        $settings = SiteSetting::all()->pluck('value', 'key')->toArray();

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update site settings.
     */
    public function update(Request $request)
    {
        $data = $request->except('_token', '_method');

        foreach ($data as $key => $value) {
            $group = 'general';
            if (str_starts_with($key, 'hero_')) {
                $group = 'hero';
            } elseif (str_starts_with($key, 'about_')) {
                $group = 'about';
            } elseif (str_starts_with($key, 'service_')) {
                $group = 'services';
            } elseif (str_starts_with($key, 'contact_') || str_contains($key, 'whatsapp')) {
                $group = 'contact';
            }

            SiteSetting::set($key, $value, $group);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan konten berhasil disimpan!');
    }
}
