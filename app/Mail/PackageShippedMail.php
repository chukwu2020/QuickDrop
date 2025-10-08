<?php

namespace App\Mail;

use App\Models\Tracking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PackageShippedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $tracking;

    public function __construct(Tracking $tracking)
    {
        $this->tracking = $tracking;
    }

    public function build()
    {
        return $this->subject('Your Package Has Been Registered And Is Ready For Shipment  ')
                    ->view('emails.emailnotifications');
    }
}
