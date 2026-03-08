<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Bus\Queueable;

class AdminCustomMessageMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subjectText;
    public $messageBody;

    public function __construct($subjectText, $messageBody)
    {
        $this->subjectText = $subjectText;
        $this->messageBody = $messageBody;
    }

    public function build()
    {
        return $this->from('no-reply@quickdropexpress.marketmindinvestments.com', 'QuickDrop Express')
            ->subject($this->subjectText)
            ->view('emails.admin-custom-message');
    }
}