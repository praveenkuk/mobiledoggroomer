<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClaimRequest;
use App\Models\Groomer;
use App\Models\Lead;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'pendingClaims' => ClaimRequest::where('status', 'pending')->count(),
            'pendingSubmissions' => \App\Models\BusinessSubmission::where('status', 'pending')->count(),
            'newLeads' => Lead::where('status', 'new')->count(),
            'totalGroomers' => Groomer::count(),
            'claimedGroomers' => Groomer::where('status', 'claimed')->count(),
            'latestClaims' => ClaimRequest::with('groomer')->latest()->limit(5)->get(),
            'latestLeads' => Lead::with('groomer')->latest()->limit(5)->get(),
        ]);
    }
}
