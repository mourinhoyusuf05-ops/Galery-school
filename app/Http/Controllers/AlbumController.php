<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Location;
use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AlbumController extends Controller
{
    /**
     * Show the dedicated admin page for creating a new album.
     */
    public function create(): View
    {
        return view('admin.albums.create', [
            'locations' => Location::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a new gallery album created by the admin.
     *
     * Optionally combines album creation with bulk photo uploads (1-34 images).
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:albums,name'],
            'description' => ['nullable', 'string', 'max:500'],
            'release_year' => ['nullable', 'integer', 'min:1900', 'max:'.(now()->year + 1)],
            'comments_enabled' => ['nullable', 'boolean'],
            'photos' => ['nullable', 'array', 'min:1', 'max:34'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
        ]);

        /** @var array<int, UploadedFile> $photos */
        $photos = $request->file('photos', []);

        $album = DB::transaction(function () use ($request, $validated, $photos): Album {
            $album = Album::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'release_year' => $validated['release_year'] ?? null,
                'comments_enabled' => $request->boolean('comments_enabled', true),
            ]);

            foreach ($photos as $index => $photo) {
                $imagePath = $photo->store('gallery', 'public');

                Photo::create([
                    'album_id' => $album->id,
                    'location_id' => $validated['location_id'] ?? null,
                    'title' => $this->photoTitle($photo, $album->name, $index),
                    'description' => null,
                    'image_path' => $imagePath,
                ]);
            }

            return $album;
        });

        $status = 'Album baru berhasil dibuat.';

        if ($photos !== []) {
            $status .= ' '.count($photos).' foto ditambahkan.';
        }

        return redirect()
            ->route('admin.index')
            ->with('status', $status);
    }

    /**
     * Toggle whether members can post new comments on photos in this album.
     */
    public function toggleComments(Album $album): RedirectResponse
    {
        $album->update(['comments_enabled' => ! $album->comments_enabled]);

        return redirect()
            ->route('admin.index')
            ->with('status', $album->comments_enabled
                ? 'Komentar album dibuka.'
                : 'Komentar album ditutup.');
    }

    /**
     * Remove an album while keeping its photos in the gallery.
     */
    public function destroy(Album $album): RedirectResponse
    {
        $album->delete();

        return redirect()
            ->route('admin.index')
            ->with('status', 'Album berhasil dihapus. Foto tetap tersimpan.');
    }

    /**
     * Build a readable photo title from the uploaded filename, falling back to the album name.
     */
    protected function photoTitle(UploadedFile $photo, string $albumName, int $index): string
    {
        $name = Str::of((string) $photo->getClientOriginalName())
            ->beforeLast('.')
            ->trim();

        if ($name->isEmpty()) {
            return $albumName.' '.($index + 1);
        }

        return Str::limit($name->headline()->toString(), 120, '');
    }
}
