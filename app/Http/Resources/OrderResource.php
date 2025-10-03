<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_number' => '#' . $this->id,
            'customer' => [
                'id' => $this->customer->id ?? null,
                'name' => $this->customer->name ?? 'N/A',
                'email' => $this->customer->email ?? 'N/A',
            ],
            'status' => $this->status,
            'status_label' => ucfirst($this->status),
            'total' => [
                'raw' => $this->total,
                'formatted' => '$' . number_format($this->total, 2),
            ],
            'order_date' => [
                'raw' => $this->created_at,
                'formatted' => $this->created_at->format('M d, Y'),
                'human' => $this->created_at->diffForHumans(),
            ],
            'addresses' => [
                'shipping' => $this->shipping_address ? json_decode($this->shipping_address, true) : null,
                'billing' => $this->billing_address ? json_decode($this->billing_address, true) : null,
            ],
            'items' => OrderItemResource::collection($this->whenLoaded('orderItems')),
            'items_count' => $this->whenLoaded('orderItems', function () {
                return $this->orderItems->count();
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}