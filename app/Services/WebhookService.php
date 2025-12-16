<?php

namespace App\Services;

use App\Models\Shop;
use App\Services\ShopifyService;
use Illuminate\Facades\Log;

class WebhookService
{
    protected $shopifyService;

    protected $topics = [
        'products/create',
        'orders/create',
        
    ];

    public function __construct(ShopifyService $shopifyService)
    {
        $this->shopifyService = $shopifyService;
    }

    public function registerAll(Shop $shop)
    {
        
        Log::debug("Going to regter hooks for $shop->id");
        $client = $this->shopifyService->clientFor($shop);
        $existing = $client->Webhook->get();

        foreach ($this->topics as $topic) {
            Log::debug("Going to regter topic for  $topic");

            $url = secure_url("/webhooks/{$this->pathFromTopic($topic)}");

            if (!$this->exists($existing, $topic, $url)) {
                $subscribeResponse = $client->Webhook->post([
                    'topic' => $topic,
                    'address' => $url,
                    'format' => 'json'
                ]);
                Log::debug("Subscription topic response is "  . json_encode($subscribeResponse));
            } else {
                Log::debug("Skipping topic $topic as it is already subscribed");

            }
        }
    }

    protected function exists($existing, $topic, $address)
    {
        foreach ($existing as $hook) {
            if ($hook['topic'] === $topic && $hook['address'] === $address) {
                return true;
            }
        }
        return false;
    }

    protected function pathFromTopic($topic)
    {
        return str_replace('/', '/', $topic);
    }
}
