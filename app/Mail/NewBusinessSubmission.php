<?php

namespace App\Mail;

use App\Models\BusinessSubmission;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NewBusinessSubmission extends Mailable
{
    public function __construct(public BusinessSubmission $submission) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'New business submitted: '.$this->submission->business_name);
    }

    public function content(): Content
    {
        return new Content(text: 'mail.new-business', with: ['url' => route('admin.submissions', ['status' => 'pending'])]);
    }
}
