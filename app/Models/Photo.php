<?php

namespace App\Models;

use Database\Factories\PhotoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['album_id', 'location_id', 'title', 'description', 'image_path'])]
class Photo extends Model
{
    /** @use HasFactory<PhotoFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Album, $this>
     */
    public function album(): BelongsTo
    {
        return $this->belongsTo(Album::class);
    }

    /**
     * @return BelongsTo<Location, $this>
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * @return HasMany<Comment, $this>
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * @return HasMany<Like, $this>
     */
    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    /**
     * Resolve a public URL for both bundled seed images and uploaded images.
     */
    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->image_path, 'images/')) {
            return asset($this->image_path);
        }

        return Storage::disk('public')->url($this->image_path);
    }

    /**
     * Determine if the given guest token has liked this photo.
     */
    public function isLikedBy(string $visitorToken): bool
    {
        if ($this->relationLoaded('likes')) {
            return $this->likes->contains('visitor_token', $visitorToken);
        }

        return $this->likes()->where('visitor_token', $visitorToken)->exists();
    }

    /**
     * Determine if new comments are allowed; photos without an album always allow them.
     */
    public function commentsEnabled(): bool
    {
        return $this->album?->comments_enabled ?? true;
    }
}
