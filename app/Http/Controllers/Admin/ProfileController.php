<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display the profile management page.
     */
    public function edit()
    {
        $profile = Profile::firstOrCreate(
            [],
            ['full_name' => 'Mustafe Yasin Mohamed']
        );

        return view('admin.profile.edit', compact('profile'));
    }

    /**
     * Update the portfolio profile.
     */
    public function update(Request $request)
    {
        $profile = Profile::firstOrCreate(
            [],
            ['full_name' => 'Mustafe Yasin Mohamed']
        );

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'professional_title' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',

            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'cv_file' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        // Upload a new profile image.
        if ($request->hasFile('profile_image')) {
            if ($profile->profile_image) {
                Storage::disk('public')->delete($profile->profile_image);
            }

            $validated['profile_image'] = $request
                ->file('profile_image')
                ->store('profiles', 'public');
        }

        // Upload a new CV.
        if ($request->hasFile('cv_file')) {
            if ($profile->cv_file) {
                Storage::disk('public')->delete($profile->cv_file);
            }

            $validated['cv_file'] = $request
                ->file('cv_file')
                ->store('cv', 'public');
        }

        $profile->update($validated);

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Profile updated successfully!');
    }
}
