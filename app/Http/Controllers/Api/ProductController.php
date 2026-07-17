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

/**
 * Class ProductController
 *
 * Controller handling API CRUD operations for products.
 *
 * @package App\Http\Controllers\Api
 */
class ProductController extends Controller
{
    use ApiResponser;

    /**
     * The business logic service layer for products.
     *
     * @var ProductService
     */
    protected ProductService $productService;

    /**
     * Injecting the ProductService into the controller.
     *
     * @param ProductService $productService
     */
    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Retrieve a collection of all products.
     *
     * @return AnonymousResourceCollection
     */
    public function index(): AnonymousResourceCollection
    {
        $products = $this->productService->getAllProducts();
        return ProductResource::collection($products);
    }

    /**
     * Store a newly created product in storage.
     *
     * @param StoreProductRequest $request
     * @return JsonResponse
     */
    public function store(StoreProductRequest $request): JsonResponse
    {
        try {
            // Separate the image file from the rest of the validated data
            $productData = $request->safe()->except('image');
            $imageFile = $request->file('image');

            $product = $this->productService->createProduct($productData, $imageFile);

            return $this->success(
                'Product added successfully',
                ['product' => new ProductResource($product->fresh('category', 'media'))],
                201
            );
        } catch (Exception $e) {
            // You can log the error here if needed: Log::error($e->getMessage());
            return $this->error('Failed to add product. Please try again.', 500);
        }
    }

    /**
     * Display the specified product along with its category details.
     *
     * @param Product $product
     * @return ProductResource
     */
    public function show(Product $product): ProductResource
    {
        $productWithCategory = $this->productService->getProductWithCategory($product);
        return new ProductResource($productWithCategory);
    }

    /**
     * Update the specified product in storage.
     *
     * @param UpdateProductRequest $request
     * @param Product $product
     * @return JsonResponse
     */
    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        try {
            // Separate the image file from the rest of the validated data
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

    /**
     * Remove the specified product from storage.
     *
     * @param Product $product
     * @return JsonResponse
     */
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
