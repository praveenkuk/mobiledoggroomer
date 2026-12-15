<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Resolves a full UK postcode to lat/lng via postcodes.io (free, no key).
 * Cached for 30 days; any failure returns null so search falls back to text matching.
 */
class PostcodeLocator
{
    public static function looksLikePostcode(string $q): bool
    {
        return (bool) preg_match('/^[A-Z]{1,2}\d[A-Z\d]?\s*(\d[A-Z]{2})?$/i', trim($q));
    }

    /** "se25 4re" -> "SE25"; "SE25" -> "SE25" */
    public static function outward(string $q): string
    {
        $clean = strtoupper(preg_replace('/\s+/', '', $q));

        return preg_match('/^(.+?)\d[A-Z]{2}$/', $clean, $m) && strlen($clean) >= 5 ? $m[1] : $clean;
    }

    /** @return array{lat:float,lng:float}|null */
    public function lookup(string $postcode): ?array
    {
        $key = 'postcode:'.strtoupper(preg_replace('/\s+/', '', $postcode));

        return Cache::remember($key, now()->addDays(30), function () use ($postcode) {
            try {
                $res = Http::timeout(4)->get('https://api.postcodes.io/postcodes/'.rawurlencode(trim($postcode)));

                return $res->ok() && $res->json('result.latitude')
                    ? ['lat' => (float) $res->json('result.latitude'), 'lng' => (float) $res->json('result.longitude')]
                    : null;
            } catch (Throwable) {
                return null;
            }
        });
    }
}
