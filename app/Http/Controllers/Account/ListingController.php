<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Groomer;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password as PasswordRule;

class ListingController extends Controller
{
    public function dashboard(Request $request)
    {
        $groomers = $request->user()->groomers()->with('county', 'town')->get();
        $newLeads = Lead::whereIn('groomer_id', $groomers->pluck('id'))->where('status', 'new')->count();

        return view('account.dashboard', compact('groomers', 'newLeads'));
    }

    public function edit(Request $request, Groomer $groomer)
    {
        $this->authorizeOwner($request, $groomer);

        return view('account.edit', ['g' => $groomer, 'allServices' => config('mdg.services')]);
    }

    public function update(Request $request, Groomer $groomer)
    {
        $this->authorizeOwner($request, $groomer);

        $data = $request->validate([
            'description' => ['nullable', 'string', 'max:1500'],
            'phone' => ['nullable', 'string', 'max:25'],
            'website' => ['nullable', 'url:http,https', 'max:500'],
            'email' => ['nullable', 'email', 'max:160'],
            'service_area_notes' => ['nullable', 'string', 'max:600'],
            'service_radius_miles' => ['nullable', 'integer', 'between:1,200'],
            'services' => ['nullable', 'array'],
            'services.*' => ['string', 'in:'.implode(',', config('mdg.services'))],
        ]);

        $groomer->update([
            'description' => $data['description'] ?? null,
            'phone' => $data['phone'] ?? null,
            'website' => $data['website'] ?? null,
            'email' => $data['email'] ?? null,
            'service_area_notes' => $data['service_area_notes'] ?? null,
            'service_radius_miles' => $data['service_radius_miles'] ?? null,
            'services_offered' => array_values($data['services'] ?? []),
            'owner_updated_at' => now(),
        ]);

        Cache::forget('sitemap:xml');

        return redirect()->route('account.edit', $groomer)->with('status', 'Saved. Your public profile is updated.');
    }

    public function leads(Request $request)
    {
        $ids = $request->user()->groomers()->pluck('id');
        $leads = Lead::with('groomer')->whereIn('groomer_id', $ids)->latest()->paginate(20);

        return view('account.leads', compact('leads'));
    }

    public function updateLead(Request $request, Lead $lead)
    {
        abort_unless($request->user()->groomers()->whereKey($lead->groomer_id)->exists(), 404);

        $data = $request->validate(['status' => ['required', 'in:new,contacted,completed,declined']]);
        $lead->update($data);

        return back()->with('status', 'Updated.');
    }

    public function password()
    {
        return view('account.password');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', PasswordRule::min(10)],
        ]);

        $request->user()->update(['password' => $data['password']]);

        return back()->with('status', 'Password changed.');
    }

    private function authorizeOwner(Request $request, Groomer $groomer): void
    {
        // 404 rather than 403 so other people's listing ids can't be probed.
        abort_unless($groomer->user_id === $request->user()->id, 404);
    }
}
