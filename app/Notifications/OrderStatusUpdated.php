<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Order;
use App\Models\Notification as CustomNotification;

class OrderStatusUpdated extends Notification
{
    use Queueable;

    public $order;

    /**
     * Create a new notification instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;

        // Save status update to custom database notifications table
        CustomNotification::create([
            'user_id' => $order->user_id,
            'title'   => 'Order Status Updated',
            'message' => "Your order #{$order->order_number} has been updated to: " . ucfirst($order->status) . ".",
            'type'    => $order->status, // pending, processing, shipped, delivered, cancelled
            'is_read' => false,
        ]);
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject("Order #{$this->order->order_number} Status Update")
                    ->greeting("Hello {$notifiable->name},")
                    ->line("Your order #{$this->order->order_number} has been updated to: " . ucfirst($this->order->status) . ".")
                    ->action('View Order Details', route('customer.orders.show', $this->order->id))
                    ->line('Thank you for shopping with us!');
    }
}
