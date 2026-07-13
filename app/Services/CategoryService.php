<?php

namespace App\Services;

use App\Models\Category;
use Exception;
use Illuminate\Support\Facades\DB;

class CategoryService
{
    public function getAllCategories()
    {
        return Category::latest()->get();
    }

    public function createCategory(array $data)
    {
        return Category::create($data);
    }

    public function getCategoryWithProducts(Category $category)
    {
        return $category->with('products');
    }

    public function updateCategory(Category $category, array $data)
    {
        $category->update($data);
        return $category;
    }

    public function deleteCategory(Category $category)
    {
        // استخدام Database Transaction هنا أضمن لأن الحذف فيه كاسكيد (Cascade) لمنتجات وميديا
        DB::transaction(function () use ($category) {
            $category->delete();
        });

        return true;
    }
}
