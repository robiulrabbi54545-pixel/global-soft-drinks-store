<?php

namespace App\Services;

use App\Mail\ContactSubmittedMail;
use App\Mail\OrderConfirmedMail;
use App\Mail\OrderStatusUpdatedMail;
use App\Models\ContactMessage;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class MailNotificationService
{
    public function isMailConfigured(): bool
    {
        $mailer = (string) config('mail.default', 'log');
        if ($mailer === 'log' || $mailer === 'array') {
            return true;
        }

        if ($mailer === 'smtp') {
            return ! empty(config('mail.mailers.smtp.host'))
                && ! empty(config('mail.from.address'));
        }

        return ! empty(config('mail.from.address'));
    }

    public function sendOrderConfirmed(Order $order): bool
    {
        try {
            $order->loadMissing('items');
            Mail::to($order->customer_email)->send(new OrderConfirmedMail($order));

            return true;
        } catch (Throwable $e) {
            Log::warning('Order confirmation email failed', [
                'order_number' => $order->order_number,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    public function sendOrderStatusUpdated(Order $order, string $previousStatus): bool
    {
        try {
            $order->loadMissing('items');
            Mail::to($order->customer_email)->send(new OrderStatusUpdatedMail($order, $previousStatus));

            return true;
        } catch (Throwable $e) {
            Log::warning('Order status email failed', [
                'order_number' => $order->order_number,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    public function sendContactNotification(ContactMessage $message): bool
    {
        $recipient = (string) config('store.support_email', '');
        if ($recipient === '') {
            return false;
        }

        try {
            Mail::to($recipient)->send(new ContactSubmittedMail($message));

            return true;
        } catch (Throwable $e) {
            Log::warning('Contact notification email failed', [
                'contact_message_id' => $message->id,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
