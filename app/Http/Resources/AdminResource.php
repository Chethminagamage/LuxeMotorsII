<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'permissions' => $this->permissions ?? [],
            'role' => 'admin',
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            
            // Conditional relationships
            'user' => new UserResource($this->whenLoaded('user')),
            'managed_products' => ProductResource::collection($this->whenLoaded('products')),
            'managed_products_count' => $this->whenCounted('products'),
        ];
    }
}