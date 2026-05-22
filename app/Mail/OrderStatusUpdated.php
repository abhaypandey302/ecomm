<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\OrderStatus;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdated extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public Order $order;
    public OrderStatus $statusLog;

    public function __construct(Order $order, OrderStatus $statusLog)
    {
        $this->order = $order->loadMissing(['items.product', 'coupon']);
        $this->statusLog = $statusLog;
    }

    public function envelope(): Envelope
    {
        $subject = match ($this->statusLog->status) {
            'processing' => 'Your Order #' . $this->order->order_number . ' is Being Processed',
            'shipped'    => 'Your Order #' . $this->order->order_number . ' Has Been Shipped!',
            'delivered'  => 'Your Order #' . $this->order->order_number . ' Has Been Delivered',
            'cancelled'  => 'Your Order #' . $this->order->order_number . ' Has Been Cancelled',
            default      => 'Order #' . $this->order->order_number . ' - Status Update',
        };

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-status-updated',
        );
    }
}
