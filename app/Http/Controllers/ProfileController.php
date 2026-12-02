<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Update the school profile shown across the whole website.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
            // A plain Google Maps link, an embed URL, or a pasted <iframe> snippet.
            'maps_embed_url' => ['nullable', 'string', 'max:5000'],
            'maps_link' => ['nullable', 'string', 'max:5000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $mapsEmbedValue = $validated['maps_embed_url'] ?? null;

        // If no embed value was given, derive it from the copied Google Maps link.
        if (blank($mapsEmbedValue) && filled($validated['maps_link'] ?? null)) {
            $mapsEmbedValue = $validated['maps_link'];
        }

        $values = [
            'school_name' => $validated['school_name'],
            'tagline' => $validated['tagline'] ?? null,
            'address' => $validated['address'] ?? null,
            'maps_embed_url' => Location::normalizeMapsEmbedUrl($mapsEmbedValue),
            'maps_link' => $validated['maps_link'] ?? null,
        ];

        if ($request->hasFile('logo')) {
            $previousLogo = Setting::get('logo_path');

            if ($previousLogo) {
                Storage::disk('public')->delete($previousLogo);
            }

            $values['logo_path'] = $request->file('logo')->store('branding', 'public');
        }

        Setting::setMany($values);

        return redirect()
            ->route('admin.index')
            ->with('status', 'Profil website berhasil diperbarui.');
    }

    /**
     * Remove a custom logo and restore the bundled school emblem.
     */
    public function removeLogo(): RedirectResponse
    {
        $logoPath = Setting::get('logo_path');

        if ($logoPath) {
            Storage::disk('public')->delete($logoPath);
        }

        Setting::setMany(['logo_path' => null]);

        return redirect()
            ->route('admin.index')
            ->with('status', 'Logo berhasil dihapus. Logo bawaan sekolah ditampilkan kembali.');
    }
}
