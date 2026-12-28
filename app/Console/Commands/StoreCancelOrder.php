<?php

// Copyright (c) ppy Pty Ltd <contact@ppy.sh>. Licensed under the GNU Affero General Public License v3.0.
// See the LICENCE file in the repository root for full licence text.

declare(strict_types=1);

namespace App\Console\Commands;

use App\Libraries\Fulfillments\FulfillmentFactory;
use App\Models\Store\Order;
use Illuminate\Console\Command;

class StoreCancelOrder extends Command
{
    protected $signature = 'store:cancel-order {orderIds}';

    public function handle()
    {
        $orderIds = explode(',', $this->argument('orderIds'));
        $orders = Order::whereIn('order_id', $orderIds)->get();

        foreach ($orders as $order) {
            \DB::transaction(fn () => $order->getConnection()->transaction(function () use ($order) {
                $this->info("Cancelling order {$order->getKey()}...");
                try {
                    $fulfillers = FulfillmentFactory::createFulfillersFor($order);
                    foreach ($fulfillers as $fulfiller) {
                        $fulfiller->revoke();
                    }

                    $payment = $order->payments()->where('cancelled', false)->first();
                    $payment?->cancel();
                    $order->cancel();
                    $this->info("{$order->getKey()} cancelled.");
                } catch (\Throwable $e) {
                    if (is_sql_unique_exception($e)) {
                        $this->warn("Payment for {$order->getKey()} already cancelled.");
                    }
                }
            }));
        }
    }
}
