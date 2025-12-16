<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class OrderWebhookReceived implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public $order;
    public $shopId;

    public function __construct($shopId, array $order)
    {
        $this->shopId = $shopId;
        $this->order = $order;
    }
  
    public function broadcastOn()
    { 
        Log::info("Broadcasting on channel shop.{$this->shopId}");

        return new PrivateChannel("shop.{$this->shopId}");
    }

    public function broadcastAs()
    {
        return 'order.created';
    }

    public function broadcastWith()
    {
        return [
            'order' => $this->order,
        ];
    }
}