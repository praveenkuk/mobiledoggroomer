<?php

namespace App\Http\Controllers;

use App\Mail\NewBusinessSubmission;
use App\Models\BusinessSubmission;
use App\Models\County;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BusinessController extends Controller
{
    public function create()
    {
        return view('pages.add-business', ['counties' => County::orderBy('name')->get(['id', 'name'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'business_name' => ['required', 'string', 'max:160'],
            'business_email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'min:10', 'max:25'],
            'postcode' => ['required', 'string', 'regex:/^[A-Za-z]{1,2}\d[A-Za-z\d]?\s*\d[A-Za-z]{2}$/'],
            'county_id' => ['nullable', 'integer', 'exists:counties,id'],
            'county_other' => ['nullable', 'string', 'max:80', 'required_without:county_id'],
            'area' => ['required', 'string', 'max:80'],
            'website' => ['nullable', 'url:http,https', 'max:500'],
            'description' => ['nullable', 'string', 'max:1500'],
            'services' => ['nullable', 'array'],
            'services.*' => ['string', 'in:'.implode(',', config('mdg.services'))],
            'coverage' => ['required', 'string', 'max:600'],
            'consent' => ['accepted'],
        ], [
            'postcode.regex' => 'Enter a full UK postcode, for example GU1 4AB.',
            'county_other.required_without' => 'Choose your county, or type it if it is not in the list.',
            'consent.accepted' => 'Please confirm you are the owner or are authorised to add this business.',
        ]);

        if ($request->filled('website_url')) { // honeypot
            return redirect()->route('business.create');
        }

        $submission = BusinessSubmission::create([
            'business_name' => trim($data['business_name']),
            'business_email' => $data['business_email'],
            'phone' => $data['phone'],
            'postcode' => strtoupper(preg_replace('/\s+/', ' ', trim($data['postcode']))),
            'county_id' => $data['county_id'] ?? null,
            'county_other' => $data['county_id'] ?? null ? null : ($data['county_other'] ?? null),
            'area' => trim($data['area']),
            'website' => $data['website'] ?? null,
            'description' => $data['description'] ?? null,
            'services' => array_values($data['services'] ?? []),
            'coverage' => $data['coverage'],
        ]);

        try {
            Mail::to(config('mdg.notify_email'))->send(new NewBusinessSubmission($submission->load('county')));
        } catch (\Throwable $e) {
            report($e); // saved already; a mail failure must not lose it or show the visitor an error
        }

        return redirect()->route('business.create')->with('business_sent', true);
    }
}
