<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductDraftRequest;
use App\Http\Resources\UserResourceFormat;
use App\Http\Response\Response;
use App\Services\ProductDraftService;
use Exception;

class ProductDraftController extends Controller
{
    protected $productDraftService;
    public function __construct(ProductDraftService $productDraftService)
    {
        $this->productDraftService = $productDraftService;
    }
   
    public function index() {
         try {
            $products = $this->productDraftService->getAllProductDraftsService();
            $data = UserResourceFormat::collection($products);
           return Response::SuccessRes(message: 'Product draft list fetched successfully', data: $data);
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function store(ProductDraftRequest $request)
    {
        try {
            $product = $this->productDraftService->createProductDraftService($request->validated());
            return Response::SuccessRes(message: 'Product draft created successfully', data: new UserResourceFormat($product));
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function show(int $id)
    {
      try {
            $product = $this->productDraftService->getProductDraftByIdService($id);
            $data = new UserResourceFormat($product);
            return Response::SuccessRes(message: 'Product draft details fetched successfully', data: $data);
        } catch (Exception $e) {
           return $this->handleException($e);
        }
    }

    public function update(ProductDraftRequest $request, int $id)
    {
        try {
            $product = $this->productDraftService->updateProductDraftService($request->validated(), $id);
            return Response::SuccessRes(message: 'Product draft updated successfully', data: $product->fresh()); 
            }catch(Exception $e) {
                return $this->handleException($e);
            }
    }

    public function destroy(int $id)
    {
        try {
            $product = $this->productDraftService->deleteProductDraftService($id);
            return Response::SuccessRes(message: 'Product draft deleted successfully', data: $product);
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }
}
