<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = SchoolSetting::first();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'school_name' => 'required|string|max:200',
            'school_name_bn' => 'nullable|string|max:200',
            'eiin_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'website' => 'nullable|url|max:200',
            'established_year' => 'nullable|integer|min:1800|max:' . date('Y'),
            'principal_name' => 'nullable|string|max:100',
            'logo' => 'nullable|image|mimes:png,jpg,svg|max:2048',
            'favicon' => 'nullable|image|mimes:png,ico|max:1024',
            'about_text' => 'nullable|string',
            'mission' => 'nullable|string',
            'vision' => 'nullable|string',
        ]);

        $settings = SchoolSetting::firstOrNew();

        if ($request->hasFile('logo')) {
            if ($settings->logo) Storage::disk('public')->delete($settings->logo);
            $validated['logo'] = $request->file('logo')->store('settings', 'public');
        }

        if ($request->hasFile('favicon')) {
            if ($settings->favicon) Storage::disk('public')->delete($settings->favicon);
            $validated['favicon'] = $request->file('favicon')->store('settings', 'public');
        }

        $settings->fill($validated);
        $settings->save();

        return redirect()->route('admin.settings.index')->with('success', 'Settings updated.');
    }
}
