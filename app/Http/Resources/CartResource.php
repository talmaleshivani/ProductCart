<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
   public function toArray(Request $request): array
    {
        return [
            'cart_id' => $this->id,
            'user_id' => $this->user_id,
            'total_items' => $this->items->sum('quantity'),
            'cart_total' => $this->items->sum(function ($item) {
                return $item->quantity * $item->product->price;
            }),
            'items' => CartItemResource::collection($this->items),
        ];
    }
}  
