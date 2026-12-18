<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MobileLoginDetailsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $firstName;
    public $businessCode;
    public $employeeCode;
    public $pin;
    public $businessName;
    public $businessLogo;

    /**
     * Create a new message instance.
     */
    public function __construct($firstName, $businessCode, $employeeCode, $pin, $businessName, $businessLogo = null)
    {
        $this->firstName = $firstName;
        $this->businessCode = $businessCode;
        $this->employeeCode = $employeeCode;
        $this->pin = $pin;
        $this->businessName = $businessName;
        $this->businessLogo = $businessLogo;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Workman Login Details',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.mobile_login',
            with: [
                'businessLogo' => $this->businessLogo,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
