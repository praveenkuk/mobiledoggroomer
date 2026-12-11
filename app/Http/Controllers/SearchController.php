<?php

namespace App\Http\Controllers;

use App\Models\Groomer;
use App\Services\PostcodeLocator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function __invoke(Request $request, PostcodeLocator $locator)
    {
        $q = trim((string) $request->query('location', ''));
        $sort = in_array($request->query('sort'), ['rating', 'reviews'], true) ? $request->query('sort') : 'rating';
        $claimedOnly = $request->boolean('claimed');

        $query = Groomer::published()->with(['county:id,name,slug', 'town:id,name,slug']);
        $note = null;
        $byDistance = false;

        if ($q !== '') {
            if (PostcodeLocator::looksLikePostcode($q)) {
                $coords = DB::getDriverName() === 'mysql' ? $locator->lookup($q) : null;

                if ($coords) {
                    // Real distance search (MySQL only, see Groomer::scopeNearest).
                    $byDistance = true;
                    $query->nearest($coords['lat'], $coords['lng'])->having('distance', '<=', 15);
                    $note = 'Showing groomers within 15 miles of '.strtoupper($q).', nearest first.';
                } else {
                    $outward = PostcodeLocator::outward($q);
                    $query->where('formatted_address', 'like', '% '.$outward.' %');
                    $note = 'Showing listings in the '.$outward.' postcode area.';
                }
            } else {
                $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $q).'%';
                $query->where(fn ($w) => $w
                    ->where('name', 'like', $like)
                    ->orWhere('formatted_address', 'like', $like)
                    ->orWhereHas('town', fn ($t) => $t->where('name', 'like', $like))
                    ->orWhereHas('county', fn ($c) => $c->where('name', 'like', $like)));
            }
        }

        if ($claimedOnly) {
            $query->where('status', 'claimed');
        }

        $query->orderedByTier();
        if (! $byDistance) {
            $sort === 'reviews'
                ? $query->orderByDesc('google_review_count')->orderByDesc('google_rating')
                : $query->orderByDesc('google_rating')->orderByDesc('google_review_count');
        }
        $query->orderBy('name');

        $groomers = $query->paginate(12)->withQueryString();

        return view('pages.search', compact('groomers', 'q', 'sort', 'claimedOnly', 'note'));
    }
}
