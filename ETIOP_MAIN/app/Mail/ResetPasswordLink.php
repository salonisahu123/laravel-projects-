<?php 
namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ResetPasswordLink extends Mailable
{
    use SerializesModels;

    public $resetLink;
   

    public function __construct($resetLink)
    {
        $this->resetLink = $resetLink;
      
    }

    public function build()
    {
        return $this->subject('Reset Your Password')
                    ->view('emails.password_reset'); // View name where the reset link is displayed
    }
}
