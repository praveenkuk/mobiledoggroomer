<?php

namespace App\Mail;

use App\Models\ClaimRequest;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ClaimRejected extends Mailable
{
    public function __construct(public ClaimRequest $claim) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'About your listing claim on Mobile Dog Groomer UK');
    }

    public function content(): Content
    {
        return new Content(text: 'mail.claim-rejected');
    }
}
