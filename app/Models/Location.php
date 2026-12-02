<?php

namespace App\Models;

use Database\Factories\LocationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'address', 'maps_embed_url'])]
class Location extends Model
{
    /** @use HasFactory<LocationFactory> */
    use HasFactory;

    /**
     * @return HasMany<Photo, $this>
     */
    public function photos(): HasMany
    {
        return $this->hasMany(Photo::class);
    }

    /**
     * Accept a plain Google Maps link, a raw embed URL, or a full Google Maps
     * iframe snippet and return an embeddable Google Maps URL.
     */
    public static function normalizeMapsEmbedUrl(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $value = trim($value);

        // A pasted <iframe> snippet: pull out its src attribute.
        if (preg_match('/src=["\']([^"\']+)["\']/', $value, $matches)) {
            $value = trim(html_entity_decode($matches[1], ENT_QUOTES));
        }

        if ($value === '') {
            return null;
        }

        // Already an embeddable map: leave it untouched.
        if (self::isEmbeddableMapsUrl($value)) {
            return $value;
        }

        // A regular Google Maps share/place link: convert it to an embed URL.
        if (self::isGoogleMapsUrl($value)) {
            return self::googleMapsEmbedUrl($value);
        }

        return $value;
    }

    /**
     * Determine whether the value already targets a Google Maps embed.
     */
    protected static function isEmbeddableMapsUrl(string $value): bool
    {
        if (str_contains($value, 'output=embed')) {
            return true;
        }

        return (bool) preg_match('~(?:google\.[a-z.]+|maps\.google\.[a-z.]+)/maps/embed~i', $value);
    }

    /**
     * Determine whether the value is any Google Maps link.
     */
    protected static function isGoogleMapsUrl(string $value): bool
    {
        $parts = parse_url($value);

        if ($parts === false || empty($parts['host'])) {
            return false;
        }

        $host = strtolower($parts['host']);

        $isGoogleHost = $host === 'google.com'
            || $host === 'www.google.com'
            || $host === 'maps.google.com'
            || $host === 'maps.app.goo.gl'
            || $host === 'goo.gl'
            || str_ends_with($host, '.google.com')
            || preg_match('/^google\.[a-z.]+$/', $host) === 1
            || preg_match('/^maps\.google\.[a-z.]+$/', $host) === 1;

        if (! $isGoogleHost) {
            return false;
        }

        $path = $parts['path'] ?? '';

        return str_contains($path, '/maps')
            || str_starts_with($host, 'maps.')
            || $host === 'maps.app.goo.gl'
            || ($host === 'goo.gl' && str_starts_with($path, '/maps'));
    }

    /**
     * Build an embeddable Google Maps URL from a regular share/place link.
     */
    protected static function googleMapsEmbedUrl(string $value): string
    {
        $latitude = null;
        $longitude = null;

        // !3dlat!4dlng place data, @lat,lng in the path, or ?q=lat,lng style params.
        if (preg_match('/!3d(-?\d+(?:\.\d+)?)!4d(-?\d+(?:\.\d+)?)/', $value, $matches)) {
            $latitude = $matches[1];
            $longitude = $matches[2];
        } elseif (preg_match('/@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/', $value, $matches)) {
            $latitude = $matches[1];
            $longitude = $matches[2];
        } elseif (preg_match('/[?&](?:q|query|ll|center|sll)=(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/i', $value, $matches)) {
            $latitude = $matches[1];
            $longitude = $matches[2];
        }

        if ($latitude !== null && $longitude !== null) {
            return 'https://www.google.com/maps?q='.rawurlencode($latitude.','.$longitude).'&output=embed';
        }

        $query = null;

        if (preg_match('#/maps/place/([^/@]+)#', $value, $matches)) {
            $query = rawurldecode(str_replace('+', ' ', $matches[1]));
        } elseif (preg_match('/[?&](?:q|query)=([^&]+)/i', $value, $matches)) {
            $query = rawurldecode(str_replace('+', ' ', $matches[1]));
        }

        if (filled($query)) {
            return 'https://www.google.com/maps?q='.rawurlencode($query).'&output=embed';
        }

        // Fall back to embedding the link itself (e.g. short links we cannot expand offline).
        return $value.(str_contains($value, '?') ? '&' : '?').'output=embed';
    }
}
