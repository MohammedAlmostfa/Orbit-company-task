<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\ProductService;
use App\Traits\ApiResponser;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    use ApiResponser;

    protected ProductService $productService;

    // حقن الخدمة في الكنترولر
    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index(): AnonymousResourceCollection
    {
        $products = $this->productService->getAllProducts();
        return ProductResource::collection($products);
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        try {
            // فصل ملف الصورة عن باقي الداتا المُتحقق منها
            $productData = $request->safe()->except('image');
            $imageFile = $request->file('image');

            $product = $this->productService->createProduct($productData, $imageFile);

            return $this->success(
                'Product added successfully',
                ['product' => new ProductResource($product->fresh('category', 'media'))],
                201
            );
        } catch (Exception $e) {
            // تقدر تعمل هنا Log::error($e->getMessage()); لو محتاج تتابع الخطأ بالـ Logs
            return $this->error('Failed to add product. Please try again.', 500);
        }
    }

    public function show(Product $product): ProductResource
    {
        $productWithCategory = $this->productService->getProductWithCategory($product);
        return new ProductResource($productWithCategory);
    }

    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        try {
            $productData = $request->safe()->except('image');
            $imageFile = $request->file('image');

            $updatedProduct = $this->productService->updateProduct($product, $productData, $imageFile);

            return $this->success(
                'Product updated successfully',
                ['product' => new ProductResource($updatedProduct->fresh('category', 'media'))]
            );
        } catch (Exception $e) {
            return $this->error('Failed to update product. Please try again.', 500);
        }
    }

    public function destroy(Product $product): JsonResponse
    {
        try {
            $this->productService->deleteProduct($product);

            return $this->success('Product deleted successfully');
        } catch (Exception $e) {
            return $this->error('Failed to delete product. Please try again.', 500);
        }
    }
}
