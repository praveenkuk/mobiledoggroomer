<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ClaimApproved;
use App\Mail\ClaimRejected;
use App\Models\ClaimRequest;
use App\Models\Groomer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class ClaimController extends Controller
{
    public function index(Request $request)
    {
        $status = in_array($request->query('status'), ['pending', 'approved', 'rejected'], true) ? $request->query('status') : 'pending';

        $claims = ClaimRequest::with('groomer.county', 'groomer.town')
            ->where('status', $status)->latest()->paginate(20)->withQueryString();

        // For claims not tied to a listing, suggest listings with a similar name.
        $suggestions = [];
        foreach ($claims as $claim) {
            if (! $claim->groomer_id && $claim->status === 'pending') {
                $word = collect(preg_split('/\s+/', preg_replace('/[^\pL\pN\s]/u', '', $claim->business_name)))
                    ->sortByDesc(fn ($w) => mb_strlen($w))->first();
                if ($word && mb_strlen($word) >= 3) {
                    $suggestions[$claim->id] = Groomer::published()->with('county', 'town')
                        ->where('name', 'like', '%'.$word.'%')->orderBy('name')->limit(8)->get();
                }
            }
        }

        return view('admin.claims', compact('claims', 'status', 'suggestions'));
    }

    public function approve(Request $request, ClaimRequest $claim)
    {
        if ($claim->status !== 'pending') {
            return back()->with('error', 'That claim has already been handled.');
        }

        $groomer = Groomer::find($claim->groomer_id ?? $request->integer('groomer_id'));
        if (! $groomer) {
            return back()->with('error', 'Pick which listing this claim is for before approving.');
        }
        if ($groomer->status === 'claimed' && $groomer->user_id) {
            return back()->with('error', "{$groomer->name} is already claimed by another account.");
        }

        $existing = User::where('email', $claim->business_email)->first();
        if ($existing && $existing->role !== 'groomer') {
            return back()->with('error', 'That email belongs to an admin account. Ask the owner for a different email.');
        }

        $user = $existing;
        DB::transaction(function () use (&$user, $claim, $groomer) {
            $user ??= User::create([
                'name' => $claim->business_name,
                'email' => $claim->business_email,
                'password' => Str::random(40),
                'role' => 'groomer',
            ]);

            $groomer->update([
                'user_id' => $user->id,
                'status' => 'claimed',
                'claimed_at' => now(),
                'phone' => $claim->phone ?: $groomer->phone,
                'email' => $groomer->email ?: $claim->business_email,
            ]);

            $claim->update(['status' => 'approved', 'groomer_id' => $groomer->id, 'reviewed_at' => now()]);
        });

        $url = null;
        if (! $existing) {
            $token = Password::broker()->createToken($user);
            $url = route('password.reset', ['token' => $token, 'email' => $user->email]);
        }

        $note = '';
        try {
            Mail::to($claim->business_email)->send(new ClaimApproved($claim->fresh('groomer'), $url));
        } catch (\Throwable $e) {
            report($e);
            $note = ' The confirmation email could not be sent, so tell the owner to use "Forgot password" at the login page.';
        }

        return back()->with('status', "Approved. {$groomer->name} is now claimed.".$note);
    }

    public function reject(ClaimRequest $claim)
    {
        if ($claim->status !== 'pending') {
            return back()->with('error', 'That claim has already been handled.');
        }

        $claim->update(['status' => 'rejected', 'reviewed_at' => now()]);

        try {
            Mail::to($claim->business_email)->send(new ClaimRejected($claim));
        } catch (\Throwable $e) {
            report($e);
        }

        return back()->with('status', 'Claim rejected.');
    }
}
