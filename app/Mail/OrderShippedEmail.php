<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderShippedEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function build()
    {
        return $this->subject("Your Order Has Been Shipped - {$this->order->order_number}")
            ->view('emails.order-shipped')
            ->with([
                'order' => $this->order,
                'buyer' => $this->order->buyer,
                'trackingNumber' => $this->order->tracking_number,
                'estimatedDelivery' => $this->order->estimated_delivery,
                'appUrl' => config('app.url'),
            ]);
    }
}
