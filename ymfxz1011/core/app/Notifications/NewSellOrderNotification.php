<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\SellOrder;

class NewSellOrderNotification extends Notification
{
    use Queueable;

    protected $sellOrder;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(SellOrder $sellOrder)
    {
        $this->sellOrder = $sellOrder;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'title' => 'Đơn bán USDT mới',
            'message' => 'Đơn bán #' . $this->sellOrder->order_number . ' cần được duyệt',
            'sell_order_id' => $this->sellOrder->id,
            'order_number' => $this->sellOrder->order_number,
            'usdt_amount' => $this->sellOrder->usdt_amount,
            'vnd_amount' => $this->sellOrder->vnd_amount,
            'user_name' => $this->sellOrder->user->fullname ?? $this->sellOrder->user->username,
            'created_at' => $this->sellOrder->created_at->toDateTimeString(),
            'action_url' => route('admin.sell-orders.show', $this->sellOrder->id)
        ];
    }
}
