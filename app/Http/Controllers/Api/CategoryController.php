<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\CategoryWithProductsResource;
use App\Models\Category;
use App\Services\CategoryService;
use App\Traits\ApiResponser;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryController extends Controller
{
    use ApiResponser;

    protected CategoryService $categoryService;

    // حقن الخدمة داخل الكنترولر
    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index(): AnonymousResourceCollection
    {
        $categories = $this->categoryService->getAllCategories();
        return CategoryResource::collection($categories);
    }

    public function store(StoreCategoryRequest $request): JsonResponse
    {
        try {
            $category = $this->categoryService->createCategory($request->validated());

            return $this->success(
                'Category added successfully',
                ['category' => new CategoryResource($category)],
                201
            );
        } catch (Exception $e) {
            // تقدر تسجل الخطأ هنا في الـ Log لو حابب: Log::error($e->getMessage());
            return $this->error('Failed to add category. Please try again.', 500);
        }
    }

    public function show(Category $category): CategoryWithProductsResource
    {
        $categoryWithProducts = $this->categoryService->getCategoryWithProducts($category);
        return new CategoryWithProductsResource($categoryWithProducts);
    }

    public function update(UpdateCategoryRequest $request, Category $category): JsonResponse
    {
        try {
            $updatedCategory = $this->categoryService->updateCategory($category, $request->validated());

            return $this->success(
                'Category updated successfully',
                ['category' => new CategoryResource($updatedCategory)]
            );
        } catch (Exception $e) {
            return $this->error('Failed to update category. Please try again.', 500);
        }
    }

    public function destroy(Category $category): JsonResponse
    {
        try {
            $this->categoryService->deleteCategory($category);

            return $this->success('Category and all its associated products deleted successfully');
        } catch (Exception $e) {
            return $this->error('Failed to delete category. Please try again.', 500);
        }
    }
}
