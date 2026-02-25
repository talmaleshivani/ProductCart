<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
     protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
        'price',
        'created_by',
        'updated_by',   
        'deleted_by'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class)->with('images');
    }

    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }
}
