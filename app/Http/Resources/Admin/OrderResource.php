<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'order_number' => $this->order_number ?? '#' . $this->id,
            'customer' => [
                'id' => $this->customer->id ?? null,
                'name' => $this->customer->user->name ?? 'N/A',
                'email' => $this->customer->user->email ?? 'N/A',
                'phone' => $this->customer->phone ?? 'N/A',
            ],
            'status' => [
                'value' => $this->status,
                'label' => ucfirst($this->status),
                'color' => $this->getStatusColor($this->status),
            ],
            'totals' => [
                'amount' => $this->total,
                'formatted' => '$' . number_format($this->total ?? 0, 2),
                'items_count' => $this->items ? $this->items->count() : 0,
            ],
            'dates' => [
                'created_at' => [
                    'raw' => $this->created_at,
                    'formatted' => $this->created_at->format('M d, Y H:i'),
                    'human' => $this->created_at->diffForHumans(),
                ],
                'updated_at' => [
                    'raw' => $this->updated_at,
                    'formatted' => $this->updated_at->format('M d, Y H:i'),
                    'human' => $this->updated_at->diffForHumans(),
                ],
            ],
            'addresses' => [
                'shipping' => $this->when(
                    $this->shippingAddress,
                    function () {
                        return [
                            'id' => $this->shippingAddress->id,
                            'full_address' => $this->shippingAddress->full_address,
                            'city' => $this->shippingAddress->city,
                            'country' => $this->shippingAddress->country,
                            'postal_code' => $this->shippingAddress->postal_code,
                        ];
                    }
                ),
            ],
            'items' => $this->when(
                $this->relationLoaded('items') && $this->items,
                function () {
                    return $this->items->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'product' => [
                                'id' => $item->product->id ?? null,
                                'name' => ($item->product->brand ?? '') . ' ' . ($item->product->model ?? ''),
                                'year' => $item->product->year ?? null,
                                'image' => $item->product->primary_image_url ?? null,
                            ],
                            'quantity' => $item->quantity,
                            'unit_price' => [
                                'raw' => $item->unit_price,
                                'formatted' => '$' . number_format($item->unit_price, 2),
                            ],
                            'total_price' => [
                                'raw' => $item->total_price,
                                'formatted' => '$' . number_format($item->total_price, 2),
                            ],
                        ];
                    });
                }
            ),
            'notes' => $this->notes,
            'metadata' => [
                'can_be_cancelled' => in_array($this->status, ['pending', 'confirmed']),
                'can_be_edited' => in_array($this->status, ['pending', 'confirmed', 'processing']),
                'can_be_deleted' => $this->status === 'cancelled' || $this->created_at->diffInDays() > 30,
                'is_refundable' => in_array($this->status, ['delivered', 'cancelled']),
            ],
        ];
    }

    /**
     * Get color based on order status
     */
    private function getStatusColor(string $status): string
    {
        return match ($status) {
            'pending' => 'orange',
            'confirmed' => 'blue',
            'processing' => 'purple',
            'shipped' => 'indigo',
            'delivered' => 'green',
            'cancelled' => 'red',
            default => 'gray',
        };
    }
}