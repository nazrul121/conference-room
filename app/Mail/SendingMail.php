<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class SendingMail extends Mailable
{
    public $booking;

    public function __construct($booking)
    {
        $this->booking = $booking;
    }

    public function build()
    {
       return $this->from('booking.conference@palmalgarments.com','Palmal Group of Industries')
        ->subject('Conference Room Booking info')
        ->view('emails.sendingMial')
        ->with('booking', $this->booking);
    }
}
