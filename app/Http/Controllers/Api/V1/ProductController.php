<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest\ListProductRequest;
use App\Http\Requests\ProductRequest\StoreProductRequest;
use App\Http\Requests\ProductRequest\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Models\ProductImage;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ListProductRequest $request)
    {
        try {
            $search  = $request->search;
            $perPage = $request->per_page ?? 10;

            $query = Product::with('images');

            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            }

            $products = $query->orderByDesc('id')->paginate($perPage);

            return response()->json([
                'status'  => true,
                'message' => 'Product list fetched successfully',
                'data'    => ProductResource::collection($products->items()),
                'pagination' => [
                    'current_page' => $products->currentPage(),
                    'per_page'     => $products->perPage(),
                    'total'        => $products->total(),
                    'last_page'    => $products->lastPage(),
                    'from'         => $products->firstItem(),
                    'to'           => $products->lastItem(),
                ],
            ], 200);
        } catch (Exception $e) {
            Log::error('Product list fetch failed', [
                'error' => $e->getMessage(),
                'filters' => $request->all()
            ]);

            return response()->json([
                'status'  => false,
                'message' => 'Failed to fetch product list',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        DB::beginTransaction();

        try {
            $product = Product::create([
                'name'       => $request->name,
                'price'      => $request->price,
                'created_by' => 1,
            ]);

            $uploadPath = public_path(env('upload.product_path', 'uploads/products'));

            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {

                    $extension = $image->getClientOriginalExtension();
                    $imageName = 'product_' . $product->id . '_' . $index . '.' . $extension;

                    $image->move($uploadPath, $imageName);

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image'      => $imageName,
                        'created_by' => 1,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Product created successfully',
                'data'    => new ProductResource($product->load('images'))
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Product creation failed', [
                'error' => $e->getMessage(),
                'request' => $request->all()
            ]);

            return response()->json([
                'status'  => false,
                'message' => 'Product creation failed',
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $product = Product::with('images')->findOrFail($id);

            return response()->json([
                'status'  => true,
                'message' => 'Product fetched successfully',
                'data'    => new ProductResource($product),
            ], 200);
        } catch (Exception $e) {
            Log::error('Product fetch failed', [
                'product_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'status'  => false,
                'message' => 'Product not found',
                'error'   => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, $id)
    {
        DB::beginTransaction();

        try {
            $product = Product::with('images')->findOrFail($id);
            $product->update([
                'name'  => $request->name ?? $product->name,
                'price' => $request->price ?? $product->price,
                'updated_by' => 1, 
            ]);

            $folderPath = env('PRODUCT_UPLOAD_PATH', 'uploads/product');
            $uploadPath = public_path($folderPath);

            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            if (!empty($request->delete_image_ids)) {
                $imagesToDelete = ProductImage::whereIn('id', $request->delete_image_ids)
                    ->where('product_id', $product->id)
                    ->get();

                foreach ($imagesToDelete as $oldImage) {
                    $filePath = $uploadPath . '/' . $oldImage->image;

                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }

                    $oldImage->delete();
                }
            }

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {

                    $extension = $image->getClientOriginalExtension();
                    $imageName = 'product_' . $product->id .  '_' . $index . '.' . $extension;

                    $image->move($uploadPath, $imageName);

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image'      => $imageName,
                        'created_by' => 1,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Product updated successfully',
                'data'    => new ProductResource($product->fresh()->load('images')),
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();

            Log::error('Product update failed', [
                'product_id' => $id,
                'error' => $e->getMessage(),
                'payload' => $request->all()
            ]);

            return response()->json([
                'status'  => false,
                'message' => 'Product update failed',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $product = Product::with('images')->find($id);

            if (!$product) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Product not found'
                ], 404);
            }

            $folderPath = env('PRODUCT_UPLOAD_PATH', 'uploads/product');
            $uploadPath = public_path($folderPath);

            if ($product->images && $product->images->count() > 0) {
                foreach ($product->images as $image) {
                    $filePath = $uploadPath . '/' . $image->image;

                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }
            }

            $product->images()->delete();

            $product->delete();

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Product and its images deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Product delete failed', [
                'product_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'status'  => false,
                'message' => 'Product delete failed',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}
