<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;
    public $verificationUrl;
    public $userName;

    /**
     * Create a new message instance.
     */
    public function __construct($otp, $verificationUrl, $userName = null)
    {
        $this->otp = $otp;
        $this->verificationUrl = $verificationUrl;
        $this->userName = $userName;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Verify Your ' . config('app.name', 'Quickdrop Express') . ' Account')
            ->view('emails.verify-otp')
            ->with([
                'otp' => $this->otp,
                'verificationUrl' => $this->verificationUrl,
                'userName' => $this->userName,
            ]);
    }
}
