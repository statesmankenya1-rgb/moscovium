<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderConfirmationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function build()
    {
        return $this->subject("Order Confirmation - {$this->order->order_number}")
            ->view('emails.order-confirmation')
            ->with([
                'order' => $this->order,
                'buyer' => $this->order->buyer,
                'items' => $this->order->items,
                'appUrl' => config('app.url'),
            ]);
    }
}
