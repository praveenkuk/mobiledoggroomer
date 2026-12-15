<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NewEnquiry extends Mailable
{
    /** @param bool $forGroomer true when sent to the groomer, false for the admin copy */
    public function __construct(public Lead $lead, public bool $forGroomer) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: ($this->forGroomer ? 'New enquiry from ' : 'Enquiry for '.$this->lead->groomer->name.' from ').$this->lead->owner_name);
    }

    public function content(): Content
    {
        return new Content(text: 'mail.new-enquiry', with: [
            'forGroomer' => $this->forGroomer,
            'adminUrl' => route('admin.leads'),
            'accountUrl' => route('account.leads'),
        ]);
    }
}
