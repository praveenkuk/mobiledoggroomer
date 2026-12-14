<?php

namespace App\Mail;

use App\Models\BusinessSubmission;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class BusinessApproved extends Mailable
{
    public function __construct(public BusinessSubmission $submission, public ?string $setPasswordUrl) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your business is now listed on Mobile Dog Groomer UK');
    }

    public function content(): Content
    {
        return new Content(text: 'mail.business-approved', with: ['loginUrl' => route('login')]);
    }
}
