<?php

namespace Database\Seeders;

use App\Models\County;
use App\Models\Groomer;
use App\Models\Town;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Imports the Wave 0 Google Places seed data (PRD §8.2/§8.3) — the ONE-TIME
 * import this project will ever run against this file. There is no
 * recurring re-scrape/freshness job (PRD §8.5, SKILL.md "Explicitly out of
 * scope"); running this seeder again is idempotent (place_id upsert) but it
 * will never be scheduled.
 *
 * Source: database/seeders/data/groomers_25_counties_FINAL.csv — 1,195 rows,
 * 25 counties, pulled 11 Dec 2026, ≈$6.14 actual Google Places API spend.
 * See PRD §6 for the full per-county breakdown and the incidental
 * (out-of-scope) CSV this import deliberately does NOT include.
 */
class GroomerImportSeeder extends Seeder
{
    use WithoutModelEvents;

    private const CSV_PATH = __DIR__.'/data/groomers_25_counties_FINAL.csv';

    public function run(): void
    {
        if (! file_exists(self::CSV_PATH)) {
            $this->command?->error('Seed CSV not found at '.self::CSV_PATH);

            return;
        }

        $handle = fopen(self::CSV_PATH, 'r');
        $header = fgetcsv($handle);

        $countyCache = [];
        $townCache = [];
        $slugCounts = [];

        $imported = 0;
        $skipped = 0;
        $seededAt = now();

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);

            if (empty($data['place_id']) || empty($data['display_name'])) {
                $skipped++;

                continue;
            }

            $countyName = trim($data['confirmed_county']);
            if ($countyName === '') {
                $skipped++;

                continue;
            }

            // County: find-or-create, cached per run to avoid 1,195 repeat queries.
            if (! isset($countyCache[$countyName])) {
                $countyCache[$countyName] = County::firstOrCreate(
                    ['slug' => Str::slug($countyName)],
                    ['name' => $countyName]
                );
            }
            $county = $countyCache[$countyName];

            // Town: Google's address doesn't give a clean "town" separate from
            // the postcode-derived local authority, so the confirmed_district
            // (e.g. "Croydon", "Guildford") is used as the town level. Noted
            // as a Wave 0 decision in HANDOFF_NOTES.md.
            $townName = trim($data['confirmed_district']) ?: null;
            $town = null;
            if ($townName) {
                $townKey = $county->id.'|'.$townName;
                if (! isset($townCache[$townKey])) {
                    $townCache[$townKey] = Town::firstOrCreate(
                        ['county_id' => $county->id, 'slug' => Str::slug($townName)],
                        ['name' => $townName]
                    );
                }
                $town = $townCache[$townKey];
            }

            // Slug: disambiguate same-named businesses in different areas
            // rather than failing the unique constraint.
            $baseSlug = Str::slug($data['display_name']);
            $slugCounts[$baseSlug] = ($slugCounts[$baseSlug] ?? 0) + 1;
            $slug = $slugCounts[$baseSlug] === 1
                ? $baseSlug
                : $baseSlug.'-'.Str::slug($countyName);

            $openingHours = $this->decodeJson($data['opening_hours_json'] ?? null);
            $types = $this->decodeJson($data['types_json'] ?? null);

            Groomer::updateOrCreate(
                ['google_place_id' => $data['place_id']],
                [
                    'county_id' => $county->id,
                    'town_id' => $town?->id,
                    'name' => $data['display_name'],
                    'slug' => $slug,
                    'formatted_address' => $data['formatted_address'] ?: null,
                    'lat' => $data['lat'] ?: null,
                    'lng' => $data['lng'] ?: null,
                    'google_rating' => $data['rating'] ?: null,
                    'google_review_count' => $data['review_count'] ?: null,
                    'google_business_status' => $data['business_status'] ?: null,
                    'google_types' => $types,
                    'opening_hours' => $openingHours,
                    'phone' => $data['phone'] ?: null,
                    'website' => $data['website'] ?: null,
                    'status' => 'unclaimed',
                    'source' => 'google_places_seed',
                    'seeded_at' => $seededAt,
                    'is_published' => true,
                    'tier' => 'free',
                ]
            );

            $imported++;
        }

        fclose($handle);

        // Refresh denormalised listing_count caches now that import is done.
        County::query()->get()->each(function (County $county) {
            $county->update(['listing_count' => $county->groomers()->published()->count()]);
        });
        Town::query()->get()->each(function (Town $town) {
            $town->update(['listing_count' => $town->groomers()->published()->count()]);
        });

        // The home page caches county counts for an hour; drop it so fresh counts show at once.
        \Illuminate\Support\Facades\Cache::forget('home:data');

        $this->command?->info("Groomer import done: {$imported} imported, {$skipped} skipped.");
    }

    private function decodeJson(?string $value): ?array
    {
        if (! $value) {
            return null;
        }

        $decoded = json_decode($value, true);

        return json_last_error() === JSON_ERROR_NONE ? $decoded : null;
    }
}
