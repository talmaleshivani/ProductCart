<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $imagePath = config('upload.product_path', 'uploads/product');

        return [
            'item_id'    => $this->id,
            'product_id' => $this->product_id,
            'product_name' => $this->product->name,
            'price' => $this->product->price,
            'quantity' => $this->quantity,
            'subtotal' => $this->quantity * $this->product->price,
        ];
    }
}
