<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'     => $this->id,
            'brand'  => $this->brand,
            'model'  => $this->model,
            'year'   => (int) $this->year,
            'price'  => (int) $this->price,   // cents or integer as per your migration
            'status' => $this->status,        // available|reserved|sold (if you added it)
            // relations (only returned when controller eager-loads them)
            'primary_image' => new ProductImageResource($this->whenLoaded('primaryImage')),
            'images'        => ProductImageResource::collection($this->whenLoaded('images')),
        ];
    }
}