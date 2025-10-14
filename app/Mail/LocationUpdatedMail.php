<?php

namespace App\Mail;

use App\Models\Tracking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LocationUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $tracking;
    public $locationText;

    public function __construct(Tracking $tracking, $locationText)
    {
        $this->tracking = $tracking;
        $this->locationText = $locationText;
    }


    public function build()
{
    return $this->from('no-reply@quickdropexpress.marketmindinvestments.com', 'QuickDrop Express')
               
                ->subject('Package Location Update - ' . $this->tracking->tracking_code)

                ->view('emails.locationupdate');
}

}