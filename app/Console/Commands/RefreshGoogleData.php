<?php

namespace App\Console\Commands;

use App\Models\Groomer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Refreshes ONLY rating, review count and business status from Google Places (New) Place Details.
 * Run by hand over SSH, e.g. quarterly:  php artisan mdg:refresh-google --dry-run
 * Needs GOOGLE_PLACES_API_KEY in .env. Remove the key from .env again afterwards.
 */
class RefreshGoogleData extends Command
{
    protected $signature = 'mdg:refresh-google
        {--county= : Only this county slug}
        {--limit=0 : Stop after this many listings (0 = all)}
        {--sleep-ms=120 : Pause between requests}
        {--dry-run : Show what would change without saving}';

    protected $description = 'Refresh Google rating, review count and business status for listings';

    public function handle(): int
    {
        $key = config('mdg.google_places_key');
        if (! $key) {
            $this->error('GOOGLE_PLACES_API_KEY is not set in .env.');

            return self::FAILURE;
        }

        $dry = (bool) $this->option('dry-run');
        $query = Groomer::query()->whereNotNull('google_place_id')->orderBy('id');
        if ($county = $this->option('county')) {
            $query->whereHas('county', fn ($q) => $q->where('slug', $county));
        }
        if ((int) $this->option('limit') > 0) {
            $query->limit((int) $this->option('limit'));
        }

        $total = (clone $query)->count();
        $this->info(($dry ? '[dry run] ' : '')."Checking {$total} listings.");

        $stats = ['updated' => 0, 'unchanged' => 0, 'closed' => 0, 'not_found' => 0, 'errors' => 0];
        $consecutiveErrors = 0;

        foreach ($query->get() as $g) {
            try {
                $res = Http::withHeaders([
                    'X-Goog-Api-Key' => $key,
                    'X-Goog-FieldMask' => 'rating,userRatingCount,businessStatus',
                ])->timeout(15)->get('https://places.googleapis.com/v1/places/'.rawurlencode($g->google_place_id));
            } catch (\Throwable $e) {
                $res = null;
            }

            if ($res && $res->status() === 404) {
                $stats['not_found']++;
                $consecutiveErrors = 0;
                $this->warn("Not found on Google (review by hand): {$g->name} [{$g->slug}]");

                continue;
            }

            if (! $res || ! $res->successful()) {
                $stats['errors']++;
                $consecutiveErrors++;
                $this->error("Error for {$g->name}: ".($res ? $res->status() : 'no response'));
                if ($consecutiveErrors >= 5) {
                    $this->error('5 errors in a row, stopping (check the API key, billing and quota).');

                    return self::FAILURE;
                }

                continue;
            }
            $consecutiveErrors = 0;

            $data = $res->json();
            $new = [
                'google_rating' => isset($data['rating']) ? number_format((float) $data['rating'], 1, '.', '') : null,
                'google_review_count' => $data['userRatingCount'] ?? null,
                'google_business_status' => $data['businessStatus'] ?? $g->google_business_status,
            ];

            $changed = collect($new)->contains(fn ($v, $k) => (string) $v !== (string) $g->{$k});
            $closed = ($new['google_business_status'] ?? null) === 'CLOSED_PERMANENTLY';

            if ($closed) {
                $stats['closed']++;
                $this->warn("Permanently closed on Google: {$g->name} [{$g->slug}]".($g->status === 'claimed' ? ' (claimed, left published, check with owner)' : ''));
            }
            $changed ? $stats['updated']++ : $stats['unchanged']++;

            if (! $dry) {
                $g->forceFill($new + ['google_synced_at' => now()]);
                if ($closed && $g->status !== 'claimed') {
                    $g->is_published = false;
                }
                $g->save();
            }

            usleep(max(0, (int) $this->option('sleep-ms')) * 1000);
        }

        if (! $dry) {
            Cache::forget('home:data');
            Cache::forget('sitemap:xml');
        }

        $this->table(array_keys($stats), [array_values($stats)]);
        $this->info($dry ? 'Dry run only, nothing saved.' : 'Done. Remember to remove GOOGLE_PLACES_API_KEY from .env.');

        return self::SUCCESS;
    }
}
