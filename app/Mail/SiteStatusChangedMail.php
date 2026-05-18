<?php

namespace App\Mail;

use App\Models\Monitor;
use Illuminate\Mail\Mailable;

class SiteStatusChangedMail extends Mailable
{
    public function __construct(
        public Monitor $monitor,
        public string $messageText
    ) {}

    public function build()
    {
        return $this
            ->subject('Site Status Changed')
            ->view('emails.site-status');
    }
}