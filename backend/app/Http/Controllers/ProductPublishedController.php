<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductPublishRequest;
use App\Http\Resources\UserResourceFormat;
use App\Http\Response\Response;
use App\Services\ProductPublishService;
use Exception;
class ProductPublishedController extends Controller
{
    protected $productPublishService;
    public function __construct(ProductPublishService $productPublishService)
    {
        $this->productPublishService = $productPublishService;
    }
    public function index()
    {
        try {
            $products = $this->productPublishService->getAllProductPublishedService();
            $data = UserResourceFormat::collection($products);
            return Response::SuccessRes(message: 'Product published list fetched successfully', data: $data);
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function store(ProductPublishRequest $request)
    {
        try {
            $publishProduct = $this->productPublishService->createProductPublishedService($request->validated());
            return Response::SuccessRes(message: 'Product publish job queued successfully', data: ['draft_id' => $publishProduct]);
        } catch (Exception $e) {
           return Response::ErrorRes($e,500);
        }
    }

    public function show(int $id)
    {
        try {
            $product = $this->productPublishService->getProductPublishedByIdService($id);
            $data =  new UserResourceFormat($product);
            return Response::SuccessRes(message: 'Product publish details fetched successfully', data: $data);
        }catch (Exception $e) {
            return $this->handleException($e, $id);
        }
    }

    public function update(ProductPublishRequest $request, int $id)
    {
        try {
            $product = $this->productPublishService->updateProductPublishedService($request->validated(), $id);
            return Response::SuccessRes(message: 'Product publish updated successfully', data: $product->fresh()); 
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }
    public function destroy(int $id)
    {
        try {
            $product = $this->productPublishService->deleteProductPublishedService($id);
            return Response::SuccessRes(message: 'Product published deleted successfully', data: new UserResourceFormat($product->fresh()));
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }
}
