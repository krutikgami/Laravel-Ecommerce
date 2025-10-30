<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResourceFormat;
use App\Http\Response\Response;
use App\Models\Category;
use Exception;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $categoryModel;
    public function __construct(Category $category)
    {
        $this->categoryModel = $category;
    }
    public function index()
    {
          try {
            $categories = $this->categoryModel->whereNull('deleted_at')->get();
            $data = UserResourceFormat::collection($categories);
            return Response::SuccessRes("Category list fetched successfully", $data,200);
        } catch (Exception $e) {
            return Response::ErrorRes($e, 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
         try {
            $category = $this->categoryModel->where('id', $id)->whereNull('deleted_at')->firstOrFail();
            $data = new UserResourceFormat($category);
            return Response::SuccessRes("Category details fetched successfully", $data,200);
        }catch (Exception $e) {
            return Response::ErrorRes($e, 500);
        }
    }   

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
