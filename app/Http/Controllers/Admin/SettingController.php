<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_title' => 'nullable|string|max:255',
            'site_description' => 'nullable|string|max:1000',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:30',
            'location' => 'nullable|string|max:255',
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->route('admin.settings.index')
            ->with('success', 'Website settings updated successfully!');
    }

    // Save the social links from the form on the dashboard.
    public function updateSocialLinks(Request $request)
    {
        $platforms = config('social');
        $links = [];

        foreach ($platforms as $key => $social) {
            $url = trim((string) $request->input("{$key}_url"));

            // People often paste "github.com/name" without https://
            if ($url !== '' && ! preg_match('~^[a-z][a-z0-9+.-]*:~i', $url)) {
                $url = 'https://'.$url;
            }

            $links["{$key}_url"] = $url === '' ? null : $url;
        }

        $request->merge($links);

        $validated = $request->validateWithBag(
            'social',
            array_map(fn () => 'nullable|url:http,https|max:255', $links),
            ['url' => 'Enter the full :attribute address, for example https://...'],
            collect($platforms)->mapWithKeys(fn ($social, $key) => ["{$key}_url" => $social['label']])->all(),
        );

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return redirect()->to(route('admin.dashboard').'#social-links')
            ->with('social_saved', 'Social links saved. Your site shows them now.');
    }
}
