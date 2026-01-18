<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    /**
     * Get all site settings formatted as key-value pairs.
     */
    public function index()
    {
        $settings = SiteSetting::all()->pluck('value', 'key');
        return response()->json($settings);
    }

    /**
     * Update site settings.
     * Expects an array of key-value pairs.
     */
    public function update(Request $request)
    {
        // Simple role check
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->validate([
            'settings' => 'required|array',
            'settings.*' => 'nullable|string' // Or whatever validation you need
        ]);

        foreach ($data['settings'] as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return response()->json([
            'message' => 'Settings updated successfully',
            'settings' => SiteSetting::all()->pluck('value', 'key')
        ]);
    }
}
