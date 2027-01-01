<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    public function index()
    {
        // Get all settings as key-value pairs
        $settings = SiteSetting::pluck('value', 'key')->toArray();
        return view('settings.index', compact('settings'));
    }

    public function store(Request $request)
    {
        $data = $request->except(['_token', 'logo', 'slide_1', 'slide_2', 'slide_3']);
        
        // Handle text settings
        foreach ($data as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        // Handle file uploads
        $fileKeys = ['logo', 'slide_1', 'slide_2', 'slide_3'];
        foreach ($fileKeys as $fileKey) {
            if ($request->hasFile($fileKey)) {
                $path = $request->file($fileKey)->store('uploads', 'public');
                SiteSetting::updateOrCreate(
                    ['key' => $fileKey],
                    ['value' => $path]
                );
            }
        }

        return redirect()->route('settings.index')->with('success', 'Pengaturan berhasil diperbarui!');
    }
}
