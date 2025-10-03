<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $productSnapshot = json_decode($this->product_snapshot ?? '{}', true);
        
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'mongo_product_id' => $this->mongo_product_id,
            'quantity' => $this->qty,
            'unit_price' => [
                'raw' => $this->unit_price,
                'formatted' => '$' . number_format($this->unit_price, 2),
            ],
            'subtotal' => [
                'raw' => $this->subtotal,
                'formatted' => '$' . number_format($this->subtotal, 2),
            ],
            'product' => [
                'name' => $productSnapshot['name'] ?? 'Unknown Product',
                'brand' => $productSnapshot['brand'] ?? 'Unknown Brand',
                'model' => $productSnapshot['model'] ?? 'Unknown Model',
                'image' => $productSnapshot['images'][0] ?? null,
            ],
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}