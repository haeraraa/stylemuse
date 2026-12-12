<?php

namespace App\Http\Controllers;

use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserProfileController extends Controller
{
    public function edit(): View
    {
        $profile = UserProfile::firstOrNew([
            'user_id' => auth()->id(),
        ]);

        return view('profile.fashion', compact('profile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'body_shape' => ['nullable', 'string', 'max:100'],
            'skin_tone' => ['nullable', 'string', 'max:100'],
            'undertone' => ['nullable', 'string', 'max:100'],
            'torso' => ['nullable', 'string', 'max:100'],
            'height' => ['nullable', 'numeric', 'min:1', 'max:300'],
            'weight' => ['nullable', 'numeric', 'min:1', 'max:500'],
            'preferred_styles' => ['nullable', 'array'],
            'preferred_styles.*' => ['string', 'max:100'],
            'favorite_colors' => ['nullable', 'array'],
            'favorite_colors.*' => ['string', 'max:100'],
        ]);

        $validated['preferred_styles'] =
            $validated['preferred_styles'] ?? [];

        $validated['favorite_colors'] =
            $validated['favorite_colors'] ?? [];

        $profile = UserProfile::firstOrNew([
            'user_id' => auth()->id(),
        ]);

        $profile->fill($validated);
        $profile->user_id = auth()->id();
        $profile->save();

         return redirect()
    ->route('dashboard')
    ->with('success', 'Fashion profile berhasil disimpan!');
    }
}