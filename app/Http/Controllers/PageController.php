<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PageController extends Controller
{
    public function privacy()
    {
        return view('legal.privacy');
    }

    public function terms()
    {
        return view('legal.terms');
    }

    public function cookies()
    {
        return view('legal.cookies');
    }

    public function contact()
    {
        return view('legal.contact');
    }

    public function sendContact(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        if ($request->filled('website_url')) { // honeypot
            return redirect()->route('contact');
        }

        try {
            Mail::to(config('mdg.notify_email'))->send(new ContactMessage($data));
        } catch (\Throwable $e) {
            report($e); // never lose the visitor's sentence-long message to an SMTP hiccup
        }

        return redirect()->route('contact')->with('contact_sent', true);
    }
}
