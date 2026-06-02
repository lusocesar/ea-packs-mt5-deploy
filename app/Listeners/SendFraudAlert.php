<?php

namespace App\Listeners;

use App\Events\FraudDetected;
use App\Mail\FraudAlertEmail;
use Illuminate\Support\Facades\Mail;

class SendFraudAlert
{
    public function handle(FraudDetected $event): void
    {
        $adminEmail = config('mail.admin_email', config('mail.from.address'));

        if ($adminEmail) {
            Mail::to($adminEmail)->send(new FraudAlertEmail($event));
        }
    }
}
