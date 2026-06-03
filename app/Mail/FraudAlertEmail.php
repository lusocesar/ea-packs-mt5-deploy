<?php

namespace App\Mail;

use App\Events\FraudDetected;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FraudAlertEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public FraudDetected $fraud) {}

    public function build(): self
    {
        return $this->subject('🚨 ALERTA DE FRAUDE — EApacksMT5')
            ->markdown('emails.fraud-alert', ['fraud' => $this->fraud]);
    }
}
