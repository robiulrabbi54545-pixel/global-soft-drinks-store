<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order, public string $previousStatus) {}

    public function envelope(): Envelope
    {
        $store = (string) config('store.name', 'soif');
        $status = ucfirst($this->order->status);

        return new Envelope(
            subject: "Order {$this->order->order_number} is now {$status} — {$store}"
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-status-updated'
        );
    }
}
