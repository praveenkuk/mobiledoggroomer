<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\BusinessApproved;
use App\Mail\BusinessRejected;
use App\Models\BusinessSubmission;
use App\Models\County;
use App\Models\Groomer;
use App\Models\Town;
use App\Models\User;
use App\Services\PostcodeLocator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class SubmissionController extends Controller
{
    public function index(Request $request)
    {
        $status = in_array($request->query('status'), ['pending', 'approved', 'rejected'], true) ? $request->query('status') : 'pending';

        $submissions = BusinessSubmission::with('county.towns', 'groomer')
            ->where('status', $status)->latest()->paginate(20)->withQueryString();

        // Warn about listings that may already exist (same phone, or a similar name).
        $duplicates = [];
        foreach ($submissions as $s) {
            if ($s->status !== 'pending') {
                continue;
            }
            $digits = preg_replace('/\D+/', '', $s->phone);
            $word = collect(preg_split('/\s+/', preg_replace('/[^\pL\pN\s]/u', '', $s->business_name)))
                ->sortByDesc(fn ($w) => mb_strlen($w))->first();

            $found = Groomer::with('county', 'town')->where(function ($q) use ($digits, $word) {
                $q->whereRaw("REPLACE(REPLACE(REPLACE(phone, ' ', ''), '-', ''), '+44', '0') = ?", [$digits]);
                if ($word && mb_strlen($word) >= 4) {
                    $q->orWhere('name', 'like', '%'.$word.'%');
                }
            })->limit(6)->get();
            $duplicates[$s->id] = $found;
        }

        return view('admin.submissions', [
            'submissions' => $submissions,
            'status' => $status,
            'duplicates' => $duplicates,
            'counties' => County::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function approve(Request $request, BusinessSubmission $submission, PostcodeLocator $locator)
    {
        if ($submission->status !== 'pending') {
            return back()->with('error', 'That submission has already been handled.');
        }

        $data = $request->validate([
            'county_id' => ['required', 'integer', 'exists:counties,id'],
            'town_id' => ['nullable', 'integer', 'exists:towns,id'],
        ], ['county_id.required' => 'Choose which county to list this business under.']);

        $county = County::findOrFail($data['county_id']);
        $town = ! empty($data['town_id']) ? Town::where('county_id', $county->id)->find($data['town_id']) : null;

        $existing = User::where('email', $submission->business_email)->first();
        if ($existing && $existing->role !== 'groomer') {
            return back()->with('error', 'That email belongs to an admin account. Ask the owner for a different email.');
        }

        // Postcode centroid, rounded to 2 decimals (about 1 km) so the exact address is never exposed.
        $coords = $locator->lookup($submission->postcode);

        $user = $existing;
        $groomer = null;
        DB::transaction(function () use (&$user, &$groomer, $submission, $county, $town, $coords) {
            $user ??= User::create([
                'name' => $submission->business_name,
                'email' => $submission->business_email,
                'password' => Str::random(40),
                'role' => 'groomer',
            ]);

            $groomer = Groomer::create([
                'user_id' => $user->id,
                'county_id' => $county->id,
                'town_id' => $town?->id,
                'name' => $submission->business_name,
                'slug' => $this->uniqueSlug($submission->business_name, $town?->slug ?? $county->slug),
                'lat' => $coords ? round($coords['lat'], 2) : null,
                'lng' => $coords ? round($coords['lng'], 2) : null,
                'phone' => $submission->phone,
                'email' => $submission->business_email,
                'website' => $submission->website,
                'description' => $submission->description,
                'service_area_notes' => $submission->coverage,
                'services_offered' => $submission->services ?: [],
                'status' => 'claimed',
                'source' => 'self_registered',
                'claimed_at' => now(),
                'owner_updated_at' => now(),
                'is_published' => true,
                'tier' => 'free',
            ]);

            $submission->update(['status' => 'approved', 'groomer_id' => $groomer->id, 'county_id' => $county->id, 'reviewed_at' => now()]);
        });

        $this->refreshCounts($county, $town);

        $url = null;
        if (! $existing) {
            $token = Password::broker()->createToken($user);
            $url = route('password.reset', ['token' => $token, 'email' => $user->email]);
        }

        $note = '';
        try {
            Mail::to($submission->business_email)->send(new BusinessApproved($submission->fresh(), $url));
        } catch (\Throwable $e) {
            report($e);
            $note = ' The confirmation email could not be sent, so tell the owner to use "Forgot password" at the login page.';
        }

        return back()->with('status', "Approved. {$groomer->name} is now listed under {$county->name}.".$note);
    }

    public function reject(BusinessSubmission $submission)
    {
        if ($submission->status !== 'pending') {
            return back()->with('error', 'That submission has already been handled.');
        }

        $submission->update(['status' => 'rejected', 'reviewed_at' => now()]);

        try {
            Mail::to($submission->business_email)->send(new BusinessRejected($submission));
        } catch (\Throwable $e) {
            report($e);
        }

        return back()->with('status', 'Submission rejected.');
    }

    private function uniqueSlug(string $name, string $place): string
    {
        $base = Str::slug($name) ?: 'groomer';
        foreach ([$base, $base.'-'.$place] as $try) {
            if (! Groomer::withTrashed()->where('slug', $try)->exists()) {
                return $try;
            }
        }
        $i = 2;
        while (Groomer::withTrashed()->where('slug', "{$base}-{$place}-{$i}")->exists()) {
            $i++;
        }

        return "{$base}-{$place}-{$i}";
    }

    private function refreshCounts(County $county, ?Town $town): void
    {
        $county->update(['listing_count' => Groomer::published()->where('county_id', $county->id)->count()]);
        $town?->update(['listing_count' => Groomer::published()->where('town_id', $town->id)->count()]);

        Cache::forget('sitemap:xml');
        Cache::forget('home:data');
        Cache::forget("local:county:{$county->id}");
        if ($town) {
            Cache::forget("local:town:{$town->id}");
        }
    }
}
