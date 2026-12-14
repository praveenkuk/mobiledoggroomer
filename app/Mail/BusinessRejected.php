<?php

namespace App\Mail;

use App\Models\BusinessSubmission;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class BusinessRejected extends Mailable
{
    public function __construct(public BusinessSubmission $submission) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'About your Mobile Dog Groomer UK submission');
    }

    public function content(): Content
    {
        return new Content(text: 'mail.business-rejected', with: ['contact' => config('mdg.contact_email')]);
    }
}
