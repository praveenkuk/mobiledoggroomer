<?php

namespace App\Http\Controllers;

use App\Mail\NewEnquiry;
use App\Models\County;
use App\Models\Groomer;
use App\Models\Lead;
use App\Models\Town;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class DirectoryController extends Controller
{
    public function county(County $county)
    {
        $towns = $county->towns()->withCount(['groomers' => fn ($q) => $q->published()])
            ->orderByDesc('groomers_count')->orderBy('name')->get()
            ->filter(fn ($t) => $t->groomers_count > 0);

        $groomers = $county->groomers()->published()->with(['county:id,name,slug', 'town:id,name,slug'])
            ->orderedByTier()->orderByDesc('google_rating')->orderByDesc('google_review_count')->orderBy('name')
            ->paginate(12);

        return view('pages.county', compact('county', 'towns', 'groomers'));
    }

    public function town(County $county, string $town)
    {
        $town = Town::where('county_id', $county->id)->where('slug', $town)->firstOrFail();

        $groomers = $town->groomers()->published()->with(['county:id,name,slug', 'town:id,name,slug'])
            ->orderedByTier()->orderByDesc('google_rating')->orderByDesc('google_review_count')->orderBy('name')
            ->paginate(12);

        return view('pages.town', compact('county', 'town', 'groomers'));
    }

    public function groomer(County $county, string $town, string $groomer)
    {
        $g = Groomer::published()->with(['county', 'town'])
            ->where('county_id', $county->id)->where('slug', $groomer)->firstOrFail();

        // Canonical URL: redirect when the town segment in the URL is wrong.
        if (($g->town?->slug ?? 'area') !== $town) {
            return redirect()->to($g->url(), 301);
        }

        $nearby = Groomer::published()->with(['county:id,name,slug', 'town:id,name,slug'])
            ->where('town_id', $g->town_id)->whereKeyNot($g->id)
            ->orderByDesc('google_rating')->orderByDesc('google_review_count')->limit(3)->get();

        return view('pages.groomer', ['g' => $g, 'nearby' => $nearby]);
    }

    public function enquire(Request $request, County $county, string $town, string $groomer)
    {
        $g = Groomer::published()->where('county_id', $county->id)->where('slug', $groomer)->firstOrFail();

        $data = $request->validate([
            'owner_name' => ['required', 'string', 'max:120'],
            'contact' => ['required', 'string', 'max:160'],
            'owner_postcode' => ['required', 'string', 'max:10'],
            'preferred_date' => ['nullable', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:1500'],
        ]);

        // Honeypot: real people never fill this in.
        if ($request->filled('website_url')) {
            return back();
        }

        $isEmail = filter_var($data['contact'], FILTER_VALIDATE_EMAIL);

        $lead = Lead::create([
            'groomer_id' => $g->id,
            'owner_name' => $data['owner_name'],
            'owner_email' => $isEmail ? $data['contact'] : null,
            'owner_phone' => $isEmail ? null : $data['contact'],
            'owner_postcode' => strtoupper($data['owner_postcode']),
            'preferred_time_window' => $data['preferred_date'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        $lead->setRelation('groomer', $g);
        $recipients = [[config('mdg.notify_email'), false]];
        // Only a claimed listing with an owner-provided email gets the enquiry directly.
        if ($g->status === 'claimed' && $g->email) {
            $recipients[] = [$g->email, true];
        }
        foreach ($recipients as [$to, $forGroomer]) {
            try {
                Mail::to($to)->send(new NewEnquiry($lead, $forGroomer));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()->to($g->url().'#enquiry')->with('enquiry_sent', true);
    }
}
