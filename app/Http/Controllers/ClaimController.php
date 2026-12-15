<?php

namespace App\Http\Controllers;

use App\Mail\NewClaimRequest;
use App\Models\ClaimRequest;
use App\Models\Groomer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ClaimController extends Controller
{
    public function create(Request $request)
    {
        $groomer = $request->query('groomer')
            ? Groomer::published()->where('slug', $request->query('groomer'))->first()
            : null;

        return view('pages.claim', compact('groomer'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'business_name' => ['required', 'string', 'max:160'],
            'business_email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'min:10', 'max:25'],
            'postcode' => ['required', 'string', 'min:3', 'max:10'],
            'coverage' => ['required', 'string', 'max:600'],
            'groomer_id' => ['nullable', 'integer', 'exists:groomers,id'],
        ]);

        if ($request->filled('website_url')) { // honeypot
            return redirect()->route('claim.create');
        }

        $claim = ClaimRequest::create([...$data, 'postcode' => strtoupper($data['postcode'])]);

        try {
            Mail::to(config('mdg.notify_email'))->send(new NewClaimRequest($claim->load('groomer')));
        } catch (\Throwable $e) {
            report($e); // the claim is saved; a mail failure must not lose it or show the visitor an error
        }

        return redirect()->route('claim.create')->with('claim_sent', true);
    }
}
