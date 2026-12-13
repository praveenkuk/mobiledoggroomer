<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Groomer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $filter = $request->query('filter');
        $odd = $filter === 'odd';
        $outreach = $filter === 'outreach';

        $query = Groomer::with('county', 'town');

        if ($outreach) {
            // Best claim prospects: unclaimed, busy on Google, with a website to contact them through.
            $query->where('status', 'unclaimed')->whereNotNull('website')
                ->where('google_review_count', '>=', 10)->orderByDesc('google_review_count');
        }
        $query->orderBy('name');

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', '%'.$q.'%')->orWhere('formatted_address', 'like', '%'.$q.'%');
            });
        }

        if ($odd) {
            // Names with characters outside Latin letters and normal punctuation (e.g. a stray CJK
            // character or emoji from a Google profile). Checked in PHP so it works on SQLite and MySQL.
            $ids = Groomer::query()->get(['id', 'name'])
                ->filter(fn ($g) => preg_match('/[^\x{0000}-\x{024F}\x{2010}-\x{206F}]/u', $g->name) === 1)
                ->pluck('id');
            $query->whereIn('id', $ids);
        }

        return view('admin.listings', [
            'groomers' => $query->paginate(25)->withQueryString(),
            'q' => $q,
            'odd' => $odd,
            'outreach' => $outreach,
        ]);
    }

    public function edit(Groomer $groomer)
    {
        $groomer->load('county', 'town');

        return view('admin.listing-edit', ['g' => $groomer]);
    }

    public function update(Request $request, Groomer $groomer)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'max:160', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('groomers', 'slug')->ignore($groomer->id)],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $groomer->update([
            'name' => trim($data['name']),
            'slug' => $data['slug'],
            'is_published' => $request->boolean('is_published'),
        ]);

        Cache::forget('sitemap:xml');
        Cache::forget('home:data');

        // Redirect to the edit page using the NEW slug (it is the route key).
        return redirect()->route('admin.listings.edit', $groomer->fresh())->with('status', 'Saved.');
    }

    /** Suggest a clean slug from a name (used by the form's "suggest" link). */
    public static function suggestSlug(string $name): string
    {
        return Str::slug($name);
    }
}
