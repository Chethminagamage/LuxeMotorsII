<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $items = $this->whenLoaded('items', collect());
        
        return [
            'id' => $this->id,
            'customer_id' => $this->customer_id,
            'items' => CartItemResource::collection($items),
            'items_count' => $items->count(),
            'total_quantity' => $items->sum('quantity'),
            'total_amount' => $items->sum(function ($item) {
                return $item->quantity * $item->product->price;
            }),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}