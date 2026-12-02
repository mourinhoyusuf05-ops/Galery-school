<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Location;
use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PhotoController extends Controller
{
    /**
     * Store a new photo uploaded by the admin.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'album_id' => ['nullable', 'integer', 'exists:albums,id'],
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $imagePath = $request->file('image')->store('gallery', 'public');

        Photo::create([
            'album_id' => $validated['album_id'] ?? null,
            'location_id' => $validated['location_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'image_path' => $imagePath,
        ]);

        return redirect()
            ->route('admin.index')
            ->with('status', 'Foto berhasil ditambahkan ke galeri.');
    }

    /**
     * Show the admin form for editing a photo.
     */
    public function edit(Photo $photo): View
    {
        return view('admin.photos.edit', [
            'photo' => $photo,
            'albums' => Album::query()->orderBy('name')->get(),
            'locations' => Location::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Update a photo's details, album, location, and optionally replace its image.
     */
    public function update(Request $request, Photo $photo): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'album_id' => ['nullable', 'integer', 'exists:albums,id'],
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $attributes = [
            'album_id' => $validated['album_id'] ?? null,
            'location_id' => $validated['location_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
        ];

        if ($request->hasFile('image')) {
            $previousPath = $photo->image_path;
            $attributes['image_path'] = $request->file('image')->store('gallery', 'public');

            if (! str_starts_with($previousPath, 'images/')) {
                Storage::disk('public')->delete($previousPath);
            }
        }

        $photo->update($attributes);

        return redirect()
            ->route('admin.photos.edit', $photo)
            ->with('status', 'Foto berhasil diperbarui.');
    }

    /**
     * Remove a photo and its uploaded file.
     */
    public function destroy(Photo $photo): RedirectResponse
    {
        if (! str_starts_with($photo->image_path, 'images/')) {
            Storage::disk('public')->delete($photo->image_path);
        }

        $photo->delete();

        return redirect()
            ->route('admin.index')
            ->with('status', 'Foto berhasil dihapus dari galeri.');
    }
}
