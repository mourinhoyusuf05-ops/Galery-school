<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Location;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    /**
     * Show the gallery feed with photos, albums, likes, and comments.
     */
    public function index(Request $request): View
    {
        $visitorToken = (string) $request->session()->get('visitor.token');

        $selectedAlbum = Album::find($request->integer('album'));

        $photosQuery = Photo::query()
            ->with([
                'album',
                'location',
                'likes',
                'comments' => fn ($query) => $query->oldest(),
            ])
            ->withCount(['likes', 'comments']);

        if ($selectedAlbum) {
            $photosQuery->where('album_id', $selectedAlbum->id);
        }

        $photos = $photosQuery
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(6, ['*'], 'photos')
            ->withQueryString();

        $albums = Album::query()
            ->withCount('photos')
            ->orderBy('name')
            ->get();

        $locations = Location::query()
            ->withCount('photos')
            ->orderBy('name')
            ->get();

        return view('gallery.index', [
            'photos' => $photos,
            'albums' => $albums,
            'locations' => $locations,
            'selectedAlbum' => $selectedAlbum,
            'visitorToken' => $visitorToken,
            'stats' => [
                'photos' => Photo::count(),
                'albums' => $albums->count(),
                'locations' => $locations->count(),
                'likes' => Like::count(),
                'comments' => Comment::count(),
            ],
        ]);
    }
}
