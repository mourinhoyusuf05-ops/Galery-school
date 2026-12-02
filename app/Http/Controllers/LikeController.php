<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    /**
     * Toggle the current guest's like for a photo.
     */
    public function toggle(Request $request, Photo $photo): RedirectResponse
    {
        $visitorToken = (string) $request->session()->get('visitor.token');

        $like = $photo->likes()->where('visitor_token', $visitorToken)->first();

        if ($like) {
            $like->delete();
        } else {
            $photo->likes()->create(['visitor_token' => $visitorToken]);
        }

        return redirect()
            ->route('gallery.index')
            ->withFragment('photo-'.$photo->id);
    }
}
