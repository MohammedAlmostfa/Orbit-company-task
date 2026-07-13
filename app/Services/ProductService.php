<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductService
{
    public function getAllProducts()
    {
        return Product::with('category')->latest()->get();
    }

    public function createProduct(array $data, $imageFile = null)
    {
        // استخدام الترانزاكشن عشان لو الصورة فيها مشكلة، الكريت يحصل له Rollback
        return DB::transaction(function () use ($data, $imageFile) {
            $product = Product::create($data);

            if ($imageFile) {
                $product->storeMediaFile($imageFile, 'products');
            }

            return $product;
        });
    }

    public function getProductWithCategory(Product $product)
    {
        return $product->load('category');
    }

    public function updateProduct(Product $product, array $data, $imageFile = null)
    {
        return DB::transaction(function () use ($product, $data, $imageFile) {
            $product->update($data);

            if ($imageFile) {
                $product->storeMediaFile($imageFile, 'products', deleteOld: true);
            }

            return $product;
        });
    }

    public function deleteProduct(Product $product)
    {
        DB::transaction(function () use ($product) {
            $product->delete();
        });

        return true;
    }
}
