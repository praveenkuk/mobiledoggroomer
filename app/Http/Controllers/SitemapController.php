<?php

namespace App\Http\Controllers;

use App\Models\County;
use App\Models\Groomer;
use App\Models\Town;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function __invoke()
    {
        // Plain string, cached for 12 hours: ~1,400 URLs and the data only changes by hand.
        $xml = Cache::remember('sitemap:xml', now()->addHours(12), function () {
            $urls = [];
            $add = function (string $loc, $lastmod = null, string $freq = 'weekly', string $prio = '0.5') use (&$urls) {
                $urls[] = ['loc' => $loc, 'lastmod' => $lastmod?->toDateString(), 'freq' => $freq, 'prio' => $prio];
            };

            $add(url('/'), null, 'daily', '1.0');
            foreach (['claim.create' => '0.4', 'contact' => '0.3', 'privacy' => '0.2', 'terms' => '0.2', 'cookies' => '0.2'] as $route => $prio) {
                $add(route($route), null, 'monthly', $prio);
            }

            $counties = County::query()->where('listing_count', '>', 0)->get(['id', 'slug', 'updated_at']);
            foreach ($counties as $c) {
                $add(url('/'.$c->slug), $c->updated_at, 'weekly', '0.8');
            }
            $countySlugs = $counties->pluck('slug', 'id');

            $towns = Town::query()->where('listing_count', '>', 0)->get(['id', 'county_id', 'slug', 'updated_at']);
            $townSlugs = [];
            foreach ($towns as $t) {
                if (! isset($countySlugs[$t->county_id])) {
                    continue;
                }
                $townSlugs[$t->id] = [$countySlugs[$t->county_id], $t->slug];
                $add(url('/'.$countySlugs[$t->county_id].'/'.$t->slug), $t->updated_at, 'weekly', '0.7');
            }

            Groomer::query()->published()->whereNotNull('town_id')
                ->get(['county_id', 'town_id', 'slug', 'updated_at'])
                ->each(function ($g) use ($add, $townSlugs) {
                    if (isset($townSlugs[$g->town_id])) {
                        $add(url('/'.$townSlugs[$g->town_id][0].'/'.$townSlugs[$g->town_id][1].'/'.$g->slug), $g->updated_at, 'monthly', '0.6');
                    }
                });

            return view('sitemap', ['urls' => $urls])->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
