<?php

namespace App\Http\Controllers;

use App\Models\County;
use App\Models\Groomer;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function __invoke()
    {
        $data = Cache::remember('home:data', now()->addHour(), function () {
            // Plain arrays only: Laravel's cache refuses to unserialize Eloquent objects by default.
            $counties = County::orderByDesc('listing_count')->orderBy('name')->get(['name', 'slug', 'listing_count'])->toArray();

            return [
                'counties' => $counties,
                'totalGroomers' => Groomer::published()->count(),
                'avgRating' => round((float) Groomer::published()->whereNotNull('google_rating')->avg('google_rating'), 1),
            ];
        });

        return view('pages.home', $data + ['maxCount' => max(1, (int) max([0, ...array_column($data['counties'], 'listing_count')]))]);
    }
}
