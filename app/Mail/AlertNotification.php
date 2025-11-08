<?php

namespace App\Mail;

use App\Models\Models\Alert;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AlertNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Alert $alert) {}

    public function build(): self
    {
        return $this->subject('Alerte stock: '.$this->alert->type)
            ->view('emails.alert')
            ->with(['alert' => $this->alert]);
    }
}



