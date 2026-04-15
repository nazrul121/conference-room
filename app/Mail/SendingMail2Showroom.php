<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;

class SendingMail2Showroom extends Mailable
{
    use Queueable, SerializesModels;

    public $showroom_booking;

    public function __construct($showroom_booking)
    {
        $this->showroom_booking = $showroom_booking;
    }

    public function build(){
        $senderEmail = $this->showroom_booking->email;
        $recipientName = $this->showroom_booking->requester;
        $systemSender = 'booking.conference@palmalgarments.com';

        $dtstamp = gmdate('Ymd\THis\Z');
        $uid = 'showroom-' . $this->showroom_booking->id . '-' . uniqid() . '@palmalgarments.com';

        // All-Day Logic
        $dtstart = date('Ymd', strtotime($this->showroom_booking->visit_date));
        $dtend   = date('Ymd', strtotime($this->showroom_booking->visit_date . ' +1 day'));

        $summary = 'Design studio booking for ' . ($this->showroom_booking->buyer->name ?? 'N/A');
        $summaryEscaped = str_replace([',', ';'], ['\,', '\;'], $summary);

        $location = str_replace([',', ';'], ['\,', '\;'], $this->showroom_booking->location ?? 'N/A');

        // Use \\n for newlines in ICS
        $desc = "Buyer: " . ($this->showroom_booking->buyer->name ?? 'N/A') . "\\n" .
                "Booked By: {$this->showroom_booking->booked_by}\\n" .
                "Location: $location";

        // --- BUILD ARRAY TO PREVENT WHITESPACE ERRORS ---
        $ical = [];
        $ical[] = 'BEGIN:VCALENDAR';
        $ical[] = 'VERSION:2.0';
        $ical[] = 'PRODID:-//Palmal Group//Booking App//EN';
        $ical[] = 'METHOD:REQUEST';
        $ical[] = 'BEGIN:VEVENT';
        $ical[] = 'UID:' . $uid;
        $ical[] = 'DTSTAMP:' . $dtstamp;
        $ical[] = 'DTSTART;VALUE=DATE:' . $dtstart;
        $ical[] = 'DTEND;VALUE=DATE:' . $dtend;
        $ical[] = 'SUMMARY:' . $summaryEscaped;
        $ical[] = 'DESCRIPTION:' . $desc;
        $ical[] = 'LOCATION:' . $location;
        $ical[] = 'STATUS:CONFIRMED';
        $ical[] = 'TRANSP:OPAQUE';
        $ical[] = 'ORGANIZER;CN="Booking Manager":mailto:' . $senderEmail;
        $ical[] = 'ATTENDEE;RSVP=TRUE;CN="IT Admin 1":mailto:nislam.it@palmalgarments.com';
        $ical[] = 'ATTENDEE;RSVP=TRUE;CN="IT Admin 2":mailto:tanmoy.it@palmalgarments.com';
        $ical[] = 'ATTENDEE;RSVP=TRUE;CN="' . $recipientName . '":mailto:' . $senderEmail;
        $ical[] = 'END:VEVENT';
        $ical[] = 'END:VCALENDAR';

        // Join with official CRLF line endings
        $icsContent = implode("\r\n", $ical);

        $recipients = [ $senderEmail, 'nislam.it@palmalgarments.com', 'tanmoy.it@palmalgarments.com'];
        //$recipients = [$senderEmail, 'hima@palmalgarments.com','tahmid@palmalgarments.com', 'aseem@palmalgarments.com', 'prashant@palmalgarments.com', 'pankaj@palmalgarments.com'];

        return $this->from($systemSender)
            ->to($recipients)
            ->subject('Design studio / Showroom Booking - ' . date('d M, Y', strtotime($this->showroom_booking->visit_date)))
            ->view('emails.sendingMial2Showroom')
            ->with('showroom_booking', $this->showroom_booking)
            ->attachData($icsContent, 'invite.ics', [
                'mime' => 'text/calendar; charset=UTF-8; method=REQUEST',
            ]);
    }
}
