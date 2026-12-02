<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Photo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Store a new comment on a photo.
     */
    public function store(Request $request, Photo $photo): RedirectResponse
    {
        abort_unless($photo->commentsEnabled(), 403, 'Komentar untuk album ini ditutup.');

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:500'],
        ]);

        $photo->comments()->create([
            'author_name' => (string) $request->session()->get('visitor.name'),
            'visitor_token' => (string) $request->session()->get('visitor.token'),
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('gallery.index')
            ->withFragment('photo-'.$photo->id)
            ->with('status', 'Komentar berhasil dikirim.');
    }

    /**
     * Update a comment owned by the current guest.
     */
    public function update(Request $request, Comment $comment): RedirectResponse
    {
        $visitorToken = (string) $request->session()->get('visitor.token');

        abort_unless($comment->isOwnedBy($visitorToken), 403, 'Anda hanya dapat mengubah komentar milik sendiri.');

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:500'],
        ]);

        $comment->update(['body' => $validated['body']]);

        return redirect()
            ->route('gallery.index')
            ->withFragment('photo-'.$comment->photo_id)
            ->with('status', 'Komentar berhasil diperbarui.');
    }

    /**
     * Delete a comment owned by the current guest or by an admin.
     */
    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        $visitorToken = (string) $request->session()->get('visitor.token');
        $isAdmin = $request->session()->get('visitor.role') === 'admin';

        abort_unless(
            $comment->isOwnedBy($visitorToken) || $isAdmin,
            403,
            'Anda tidak memiliki izin untuk menghapus komentar ini.',
        );

        $photoId = $comment->photo_id;
        $comment->delete();

        return redirect()
            ->route('gallery.index')
            ->withFragment('photo-'.$photoId)
            ->with('status', 'Komentar berhasil dihapus.');
    }
}
