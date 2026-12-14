<?php

namespace App\Support;

use App\Models\County;
use App\Models\Groomer;
use App\Models\Town;
use Illuminate\Support\Facades\Cache;

/**
 * Hand-written county copy lives in config/county_content.php. Everything else here is built from
 * real listing data, so it never invents local facts.
 */
class LocalContent
{
    /** @return array<int, array{0:string,1:string}> */
    public static function sharedFaqs(): array
    {
        return config('county_content.shared_faqs', []);
    }

    /** @return array{intro:?string, faqs:array<int, array{0:string,1:string}>} */
    public static function county(County $county): array
    {
        $c = config("county_content.counties.{$county->slug}", []);

        return [
            'intro' => $c['intro'] ?? null,
            'faqs' => array_merge($c['faqs'] ?? [], self::sharedFaqs()),
        ];
    }

    /** One data-driven sentence for a county page, e.g. "Right now 91 groomers are listed ...". */
    public static function countyDataSentence(County $county, $towns): string
    {
        $stats = Cache::remember("local:county:{$county->id}", 3600, fn () => [
            'total' => Groomer::published()->where('county_id', $county->id)->count(),
            'busy' => Groomer::published()->where('county_id', $county->id)->where('google_review_count', '>=', 20)->count(),
            'claimed' => Groomer::published()->where('county_id', $county->id)->where('status', 'claimed')->count(),
        ]);

        $top = collect($towns)->take(3)->pluck('name')->all();
        $s = "Right now {$stats['total']} mobile dog ".($stats['total'] === 1 ? 'groomer is' : 'groomers are')." listed across {$county->name}";
        if ($top) {
            $s .= ', with the most around '.self::joinNames($top);
        }
        $s .= '.';
        if ($stats['busy'] > 0) {
            $s .= " {$stats['busy']} of them have 20 or more Google reviews.";
        }
        if ($stats['claimed'] > 0) {
            $s .= " {$stats['claimed']} ".($stats['claimed'] === 1 ? 'has' : 'have').' been claimed and confirmed by the owner.';
        }

        return $s;
    }

    /** Two short paragraphs for a town or area page, built from listing data. @return array<int,string> */
    public static function townParagraphs(Town $town, County $county): array
    {
        $stats = Cache::remember("local:town:{$town->id}", 3600, function () use ($town) {
            $q = fn () => Groomer::published()->where('town_id', $town->id);

            return [
                'total' => $q()->count(),
                'busy' => $q()->where('google_review_count', '>=', 20)->count(),
                'claimed' => $q()->where('status', 'claimed')->count(),
            ];
        });

        $n = $stats['total'];
        $variant = crc32($town->slug) % 3;
        $name = $town->name;

        $lead = match (true) {
            $n === 0 => "We do not have any mobile dog groomers listed for {$name} in {$county->name} yet.",
            $n === 1 => "One mobile dog groomer is listed for {$name} in {$county->name}.",
            default => match ($variant) {
                0 => "{$n} mobile dog groomers are listed for {$name} in {$county->name}.",
                1 => "You can compare {$n} mobile dog groomers for {$name}, {$county->name}.",
                default => "There are {$n} mobile dog groomers listed for {$name} in {$county->name}.",
            },
        };

        if ($stats['busy'] > 0 && $n > 1) {
            $lead .= " {$stats['busy']} of them have 20 or more Google reviews.";
        }
        if ($stats['claimed'] > 0) {
            $lead .= " {$stats['claimed']} ".($stats['claimed'] === 1 ? 'is' : 'are').' claimed, meaning the owner has confirmed the details.';
        }

        $second = match ($variant) {
            0 => 'A mobile groomer comes to you, so the address on a listing is where the business is based, not the only place it works. Before you book, ask whether they cover your postcode and what the quote includes.',
            1 => 'Because mobile groomers travel, a listing’s address shows where the business is based rather than where it works. Check that your postcode is covered and ask what the price includes before you commit.',
            default => 'These groomers drive to your door, so the listed address is their base, not the limit of their area. Always confirm they cover your postcode, and ask what is included in the quote.',
        };

        return [$lead, $second];
    }

    private static function joinNames(array $names): string
    {
        if (count($names) <= 1) {
            return $names[0] ?? '';
        }
        $last = array_pop($names);

        return implode(', ', $names).' and '.$last;
    }
}
