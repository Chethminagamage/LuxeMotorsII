<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'amount' => $this->amount,
            'formatted_amount' => '$' . number_format($this->amount / 100, 2),
            'method' => $this->method,
            'method_display' => ucwords(str_replace('_', ' ', $this->method)),
            'status' => $this->status,
            'status_display' => ucwords($this->status),
            'transaction_id' => $this->transaction_id,
            'processed_at' => $this->processed_at?->format('Y-m-d H:i:s'),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }
}