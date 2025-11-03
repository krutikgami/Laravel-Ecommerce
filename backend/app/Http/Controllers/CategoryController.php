<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Response\Response;
use App\Http\Services\SearchService;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Exception;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected $categoryService;
    protected $searchService;

    public function __construct(CategoryService $service)
    {
        $this->categoryService = $service;
        $this->searchService = new SearchService('Category');
    }

    public function index(Request $request): JsonResponse
    {
        try {
            $query = $request->input('q', '');
            $filters = [];
            if ($request->has('is_active')) {
                $filters['is_active'] =  $request->input('is_active');
            }
            $results = $this->searchService->search($query, $filters);
            return Response::SuccessRes('Category list fetched successfully',  CategoryResource::collection($results));
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $category = $this->categoryService->getByIdService($id);
            if (!$category) {
                return Response::ErrorRes(new Exception('Category not found'), 404);
            }
            return Response::SuccessRes('Category details fetched successfully',new CategoryResource($category));
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function store(CategoryRequest $request): JsonResponse
    {
        try {
            $category = $this->categoryService->createService($request->validated());
            return Response::SuccessRes('Category created successfully', new CategoryResource($category), 201);
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function update(CategoryRequest $request, int $id): JsonResponse
    {
        try {
            $category = $this->categoryService->updateService($request->validated(), $id);
            return Response::SuccessRes('Category updated successfully', new CategoryResource($category));
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->categoryService->deleteService($id);
            return Response::SuccessRes('Category deleted successfully');
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }
}
