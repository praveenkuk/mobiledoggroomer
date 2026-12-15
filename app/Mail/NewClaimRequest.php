<?php

namespace App\Mail;

use App\Models\ClaimRequest;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NewClaimRequest extends Mailable
{
    public function __construct(public ClaimRequest $claim) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'New listing claim: '.$this->claim->business_name);
    }

    public function content(): Content
    {
        return new Content(text: 'mail.new-claim', with: ['url' => route('admin.claims', ['status' => 'pending'])]);
    }
}
