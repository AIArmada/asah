<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\TeamEnquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TeamEnquiryReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public TeamEnquiry $enquiry) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New team training enquiry from '.$this->enquiry->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.team-enquiry-received',
            with: ['enquiry' => $this->enquiry],
        );
    }
}
