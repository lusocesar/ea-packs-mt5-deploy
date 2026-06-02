<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PurchaseConfirmationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function build(): self
    {
        return $this->subject(__('Pagamento Confirmado — ') . $this->order->product->localized_name)
            ->markdown('emails.purchase-confirmation', ['order' => $this->order]);
    }
}
