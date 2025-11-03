<?php

namespace App\Services;

use App\Repositories\CategoryRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class CategoryService
{
    protected CategoryRepository $categoryRepo;

    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->categoryRepo = $categoryRepository;
    }

    public function getAllServices()
    {
        try {
            return $this->categoryRepo->all();
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function getByIdService($id)
    {
        try {
            $category = $this->categoryRepo->find($id);
            if (!$category) {
                throw new Exception('Category not found.');
            }
            return $category;
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function createService(array $data)
    {
        try {
            $data['created_by_id'] = auth()->id();
            return $this->categoryRepo->create($data);
        } catch (Exception $e) {
           throw $e;
        }
    }

    public function updateService(array $data, int $id)
    {
        try {
            $data['updated_by_id'] = auth()->id();
            $category = $this->categoryRepo->update($id, $data);
            if (!$category) {
                throw new Exception("Category not found.");
            }
            return $category;
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function deleteService($id)
    {
        try {
            $deleted = $this->categoryRepo->delete($id);
            if (!$deleted) {
                throw new Exception("Category not found or already deleted.");
            }
            return true;
        } catch (Exception $e) {
            throw $e;
        }
    }
}
