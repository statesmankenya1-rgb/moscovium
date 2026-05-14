<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentReceivedEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function build()
    {
        return $this->subject("Payment Received - Order {$this->order->order_number}")
            ->view('emails.payment-received')
            ->with([
                'order' => $this->order,
                'seller' => $this->order->seller,
                'amount' => $this->order->total_amount,
                'appUrl' => config('app.url'),
            ]);
    }
}
