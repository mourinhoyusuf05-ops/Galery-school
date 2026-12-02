<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Location;
use App\Models\Photo;
use App\Models\Setting;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Show the admin dashboard with the media, album, and location managers.
     */
    public function index(): View
    {
        $photos = Photo::query()
            ->with(['album', 'location'])
            ->withCount(['likes', 'comments'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $albums = Album::query()
            ->withCount('photos')
            ->orderBy('name')
            ->get();

        $locations = Location::query()
            ->withCount('photos')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('admin.index', [
            'photos' => $photos,
            'albums' => $albums,
            'locations' => $locations,
            'hasUploadedLogo' => filled(Setting::get('logo_path')),
            'stats' => [
                'photos' => $photos->count(),
                'albums' => $albums->count(),
                'locations' => $locations->count(),
                'comments' => Comment::count(),
                'likes' => Like::count(),
            ],
        ]);
    }
}
