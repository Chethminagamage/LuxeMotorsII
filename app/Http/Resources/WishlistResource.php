<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WishlistResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $items = $this->whenLoaded('items', collect());
        
        return [
            'id' => $this->id,
            'customer_id' => $this->customer_id,
            'items' => WishlistItemResource::collection($items),
            'items_count' => $items->count(),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            
            // Conditional relationships
            'customer' => new CustomerResource($this->whenLoaded('customer')),
        ];
    }
}