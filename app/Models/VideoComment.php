<?php

namespace App\Models;

use Database\Factories\VideoCommentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['video_id', 'author_name', 'visitor_token', 'body'])]
class VideoComment extends Model
{
    /** @use HasFactory<VideoCommentFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Video, $this>
     */
    public function video(): BelongsTo
    {
        return $this->belongsTo(Video::class);
    }

    /**
     * Determine if the comment belongs to the current guest token.
     */
    public function isOwnedBy(string $visitorToken): bool
    {
        return hash_equals($this->visitor_token, $visitorToken);
    }
}
