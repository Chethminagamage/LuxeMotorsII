<?php

namespace App\Observers;

use App\Models\Order;
use App\Jobs\SendOrderConfirmationEmail;
use App\Jobs\UpdateInventoryJob;
use App\Events\OrderCreated;
use App\Events\OrderStatusChanged;

class OrderObserver
{
    /**
     * Handle the Order "creating" event.
     */
    public function creating(Order $order): void
    {
        // Generate unique order number if not set
        if (empty($order->order_number)) {
            $order->order_number = 'LM-' . date('Ymd') . '-' . str_pad(Order::count() + 1, 6, '0', STR_PAD_LEFT);
        }
    }

    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        // Fire order created event for listeners
        event(new OrderCreated($order));
        
        // Queue email notification
        SendOrderConfirmationEmail::dispatch($order);
        
        // Queue inventory update
        UpdateInventoryJob::dispatch($order);
        
        // Log order creation
        \Log::info('Order created', ['order_id' => $order->id, 'customer_id' => $order->customer_id]);
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        // Check if order status changed
        if ($order->isDirty('order_status_id')) {
            event(new OrderStatusChanged($order, $order->getOriginal('order_status_id')));
            
            \Log::info('Order status changed', [
                'order_id' => $order->id,
                'old_status' => $order->getOriginal('order_status_id'),
                'new_status' => $order->order_status_id
            ]);
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        // Log order deletion
        \Log::info('Order deleted', ['order_id' => $order->id]);
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        \Log::info('Order restored', ['order_id' => $order->id]);
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        \Log::info('Order force deleted', ['order_id' => $order->id]);
    }
}
