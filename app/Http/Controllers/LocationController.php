<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    /**
     * Show the admin page for adding a new location.
     */
    public function create(): View
    {
        return view('admin.locations.create');
    }

    /**
     * Store a new school location.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:255'],
            // A plain Google Maps link, an embed URL, or a pasted <iframe> snippet.
            'maps_embed_url' => ['nullable', 'string', 'max:5000'],
            'maps_link' => ['nullable', 'string', 'max:5000'],
        ]);

        $mapsValue = $validated['maps_embed_url'] ?? $validated['maps_link'] ?? null;

        Location::create([
            'name' => $validated['name'],
            'address' => $validated['address'] ?? null,
            'maps_embed_url' => Location::normalizeMapsEmbedUrl($mapsValue),
        ]);

        return redirect()
            ->route('admin.index')
            ->with('status', 'Lokasi berhasil ditambahkan.');
    }

    /**
     * Remove a location. Photos stay in the gallery without a location.
     */
    public function destroy(Location $location): RedirectResponse
    {
        $location->delete();

        return redirect()
            ->route('admin.index')
            ->with('status', 'Lokasi berhasil dihapus.');
    }
}
