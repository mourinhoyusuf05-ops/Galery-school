<?php

namespace App\Models;

use Database\Factories\VideoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['album_id', 'location_id', 'title', 'description', 'video_path'])]
class Video extends Model
{
    /** @use HasFactory<VideoFactory> */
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
     * @return HasMany<VideoComment, $this>
     */
    public function comments(): HasMany
    {
        return $this->hasMany(VideoComment::class);
    }

    /**
     * @return HasMany<VideoLike, $this>
     */
    public function likes(): HasMany
    {
        return $this->hasMany(VideoLike::class);
    }

    /**
     * Resolve a public URL for both bundled demo videos and uploaded videos.
     */
    public function getVideoUrlAttribute(): string
    {
        if (str_starts_with($this->video_path, 'videos/')) {
            return asset($this->video_path);
        }

        return Storage::disk('public')->url($this->video_path);
    }

    /**
     * Determine if the given guest token has liked this video.
     */
    public function isLikedBy(string $visitorToken): bool
    {
        if ($this->relationLoaded('likes')) {
            return $this->likes->contains('visitor_token', $visitorToken);
        }

        return $this->likes()->where('visitor_token', $visitorToken)->exists();
    }
}
