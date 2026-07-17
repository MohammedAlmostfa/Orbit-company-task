<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Facades\DB;

/**
 * Class CategoryService
 *
 * Handles the business logic for Category operations.
 *
 * @package App\Services
 */
class CategoryService
{
    /**
     * Retrieve all categories ordered by newest first.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllCategories()
    {
        return Category::latest()->get();
    }

    /**
     * Create a new category record.
     *
     * @param array $data
     * @return Category
     */
    public function createCategory(array $data): Category
    {
        return Category::create($data);
    }

    /**
     * Load the products relationship for a specific category.
     *
     * @param Category $category
     * @return Category
     */
    public function getCategoryWithProducts(Category $category): Category
    {
        return $category->load('products');
    }

    /**
     * Update an existing category record.
     *
     * @param Category $category
     * @param array $data
     * @return Category
     */
    public function updateCategory(Category $category, array $data): Category
    {
        $category->update($data);

        return $category;
    }

    /**
     * Delete a category within a database transaction.
     *
     * @param Category $category
     * @return void
     */
    public function deleteCategory(Category $category): void
    {
        DB::transaction(function () use ($category) {
            $category->delete();
        });
    }
}
