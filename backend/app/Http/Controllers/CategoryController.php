<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Http\Response\Response;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Exception;

class CategoryController extends Controller
{
    protected $categoryService;

    public function __construct(CategoryService $service)
    {
        $this->categoryService = $service;
    }

    public function index(): JsonResponse
    {
        try {
            $categories = $this->categoryService->getAllServices();
            return Response::SuccessRes('Category list fetched successfully', $categories);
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
            return Response::SuccessRes('Category details fetched successfully', $category);
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function store(CategoryRequest $request): JsonResponse
    {
        try {
            $category = $this->categoryService->createService($request->validated());
            return Response::SuccessRes('Category created successfully', $category, 201);
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function update(CategoryRequest $request, int $id): JsonResponse
    {
        try {
            $category = $this->categoryService->updateService($request->validated(), $id);
            return Response::SuccessRes('Category updated successfully', $category);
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
