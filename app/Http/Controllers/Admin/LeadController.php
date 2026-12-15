<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public const STATUSES = ['new', 'contacted', 'completed', 'declined'];

    public function index(Request $request)
    {
        $status = in_array($request->query('status'), self::STATUSES, true) ? $request->query('status') : null;

        $leads = Lead::with('groomer.county', 'groomer.town')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()->paginate(25)->withQueryString();

        return view('admin.leads', ['leads' => $leads, 'status' => $status, 'statuses' => self::STATUSES]);
    }

    public function update(Request $request, Lead $lead)
    {
        $data = $request->validate(['status' => ['required', 'in:'.implode(',', self::STATUSES)]]);
        $lead->update($data);

        return back()->with('status', 'Enquiry marked '.$data['status'].'.');
    }
}
