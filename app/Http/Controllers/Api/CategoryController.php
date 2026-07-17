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

/**
 * Class CategoryController
 *
 * Controller handling API CRUD operations for categories.
 *
 * @package App\Http\Controllers\Api
 */
class CategoryController extends Controller
{
    use ApiResponser;

    /**
     * The business logic service layer for categories.
     *
     * @var CategoryService
     */
    protected CategoryService $categoryService;

    /**
     * Injecting the CategoryService into the controller.
     *
     * @param CategoryService $categoryService
     */
    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    /**
     * Retrieve a collection of all categories.
     *
     * @return AnonymousResourceCollection
     */
    public function index(): AnonymousResourceCollection
    {
        $categories = $this->categoryService->getAllCategories();
        return CategoryResource::collection($categories);
    }

    /**
     * Store a newly created category in storage.
     *
     * @param StoreCategoryRequest $request
     * @return JsonResponse
     */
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
            // You can log the error here if needed: Log::error($e->getMessage());
            return $this->error('Failed to add category. Please try again.', 500);
        }
    }

    /**
     * Display the specified category along with its related products.
     *
     * @param Category $category
     * @return CategoryWithProductsResource
     */
    public function show(Category $category): CategoryWithProductsResource
    {
        $categoryWithProducts = $this->categoryService->getCategoryWithProducts($category);
        return new CategoryWithProductsResource($categoryWithProducts);
    }

    /**
     * Update the specified category in storage.
     *
     * @param UpdateCategoryRequest $request
     * @param Category $category
     * @return JsonResponse
     */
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

    /**
     * Remove the specified category and cascade delete its associated products.
     *
     * @param Category $category
     * @return JsonResponse
     */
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
