<?php

namespace App\Listeners;

use App\Events\OrderPaid;
use App\Mail\PurchaseConfirmationEmail;
use Illuminate\Support\Facades\Mail;

class SendPurchaseConfirmation
{
    public function handle(OrderPaid $event): void
    {
        Mail::to($event->order->user->email)->send(new PurchaseConfirmationEmail($event->order));
    }
}
