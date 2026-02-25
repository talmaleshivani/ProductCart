<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\CartRequest\AddToCartRequest;
use App\Http\Requests\CartRequest\ListCartRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function addToCart(AddToCartRequest $request)
    {
        DB::beginTransaction();

        try {
            $userId = 1;

            $quantity = $request->quantity ?? 1;

            $product = Product::findOrFail($request->product_id);

            $cart = Cart::firstOrCreate([
                'user_id' => $userId
            ]);

            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $product->id)
                ->first();

            if ($cartItem) {
                $cartItem->increment('quantity', $quantity);
            } else {
                CartItem::create([
                    'cart_id'    => $cart->id,
                    'product_id' => $product->id,
                    'quantity'   => $quantity,
                    'price'      => $product->price,
                ]);
            }

            $cart->load('items.product');

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Product added to cart successfully',
                'data'    => new CartResource($cart)
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Add to cart failed', [
                'error' => $e->getMessage(),
                'payload' => $request->all()
            ]);

            return response()->json([
                'status'  => false,
                'message' => 'Failed to add product to cart',
                'error'   => $e->getMessage()
            ], 500);
        }
    }


    public function viewCart(ListCartRequest $request)
    {
        try {
            
            $userId = 1;
            $createdBy = 1; 

            $cart = Cart::with([
                'items' => function ($query) use ($createdBy) {
                    $query->whereHas('product', function ($q) use ($createdBy) {
                        $q->where('created_by', $createdBy);
                    })->with('product');
                }
            ])
                ->where('user_id', $userId)
                ->first();


            if (!$cart) {
                return response()->json([
                    'status'  => true,
                    'message' => 'Cart not found',
                    'data'    => [
                        'cart_id' => null,
                        'user_id' => $userId,
                        'total_items' => 0,
                        'cart_total' => 0,
                        'items' => []
                    ]
                ], 200);
            }

            $filteredItems = $cart->items->filter(function ($item) {
                return !is_null($item->product);
            });

            if ($filteredItems->isEmpty()) {
                return response()->json([
                    'status'  => true,
                    'message' => 'Cart is empty for created_by = 1 products',
                    'data'    => [
                        'cart_id' => $cart->id,
                        'user_id' => $userId,
                        'total_items' => 0,
                        'cart_total' => 0,
                        'items' => []
                    ]
                ], 200);
            }

            $cart->setRelation('items', $filteredItems->values());

            return response()->json([
                'status'  => true,
                'message' => 'Cart items fetched successfully (filtered by created_by)',
                'data'    => new CartResource($cart)
            ], 200);
        } catch (\Exception $e) {
            Log::error('View cart failed', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch cart items',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
