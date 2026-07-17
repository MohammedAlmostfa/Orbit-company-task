<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

/**
 * Class ProductService
 *
 * Handles the business logic for Product operations.
 *
 * @package App\Services
 */
class ProductService
{
    /**
     * Retrieve all products with their associated category, ordered by newest first.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllProducts()
    {
        return Product::with('category')->latest()->get();
    }

    /**
     * Create a new product record and handle media upload within a transaction.
     *
     * @param array $data
     * @param \Illuminate\Http\UploadedFile|null $imageFile
     * @return Product
     */
    public function createProduct(array $data, $imageFile = null): Product
    {
        return DB::transaction(function () use ($data, $imageFile) {

            $product = Product::create($data);

            if ($imageFile) {
                $product->storeMediaFile($imageFile, 'products');
            }

            return $product;
        });
    }

    /**
     * Load the category relationship for a specific product.
     *
     * @param Product $product
     * @return Product
     */
    public function getProductWithCategory(Product $product): Product
    {
        return $product->load('category');
    }

    /**
     * Update an existing product record and refresh its media file within a transaction.
     *
     * @param Product $product
     * @param array $data
     * @param \Illuminate\Http\UploadedFile|null $imageFile
     * @return Product
     */
    public function updateProduct(Product $product, array $data, $imageFile = null): Product
    {
        return DB::transaction(function () use ($product, $data, $imageFile) {

            $product->update($data);

            if ($imageFile) {
                $product->storeMediaFile($imageFile, 'products', deleteOld: true);
            }

            return $product;
        });
    }

    /**
     * Delete a product record within a database transaction.
     *
     * @param Product $product
     * @return void
     */
    public function deleteProduct(Product $product): void
    {
        DB::transaction(function () use ($product) {
            $product->delete();
        });
    }
}
