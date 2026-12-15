<?php

namespace App\Mail;

use App\Models\ClaimRequest;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ClaimApproved extends Mailable
{
    public function __construct(public ClaimRequest $claim, public ?string $setPasswordUrl) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your listing on Mobile Dog Groomer UK is confirmed');
    }

    public function content(): Content
    {
        return new Content(text: 'mail.claim-approved', with: ['loginUrl' => route('login')]);
    }
}
