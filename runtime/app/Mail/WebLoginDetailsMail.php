<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WebLoginDetailsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $email;
    public $password;
    public $employeeName;
    public $businessName;
    public $businessLogo;

    /**
     * Create a new message instance.
     */
    public function __construct($email, $password, $employeeName, $businessName = 'Our Company', $businessLogo = null)
    {
        $this->email = $email;
        $this->password = $password;
        $this->employeeName = $employeeName;
        $this->businessName = $businessName;
        $this->businessLogo = $businessLogo;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Web Portal Login Details',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.web_login_details',
            with: [
                'email' => $this->email,
                'password' => $this->password,
                'employeeName' => $this->employeeName,
                'businessName' => $this->businessName,
                'businessLogo' => $this->businessLogo,
                'loginUrl' => 'https://somya.acttconnect.com'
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
