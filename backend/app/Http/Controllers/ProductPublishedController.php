<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductPublishRequest;
use App\Http\Resources\ProductPublishResource;
use App\Http\Resources\UserResourceFormat;
use App\Http\Response\Response;
use App\Http\Services\SearchService;
use App\Services\ProductPublishService;
use Exception;
use Illuminate\Http\Request;

class ProductPublishedController extends Controller
{
    protected $productPublishService;
    protected $searchService;
    public function __construct(ProductPublishService $productPublishService)
    {
        $this->productPublishService = $productPublishService;
        $this->searchService = new SearchService('ProductPublished');
    }
    public function index(Request $request)
    {
        try {
            $query = $request->input('q', '');
            $possibleFilters = [
                'is_active',
                'is_assured',
                'is_live',
                'is_discontinued'
            ];
            $filters = [];
            foreach ($possibleFilters as $filter) {
                if ($request->has($filter)) {
                    $filters[$filter] =  $request->input($filter);
                }
            }
            $results = $this->searchService->search($query, $filters);
            return Response::SuccessRes(message: 'Product published list fetched successfully', data: ProductPublishResource::collection($results));
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function store(ProductPublishRequest $request)
    {
        try {
            $publishProduct = $this->productPublishService->createProductPublishedService($request->validated());
            return Response::SuccessRes(message: 'Product publish job queued successfully');
        } catch (Exception $e) {
           return Response::ErrorRes($e,500);
        }
    }

    public function show(int $id)
    {
        try {
            $product = $this->productPublishService->getProductPublishedByIdService($id);
            return Response::SuccessRes(message: 'Product publish details fetched successfully', data: new ProductPublishResource((object)$product));
        }catch (Exception $e) {
            return $this->handleException($e, $id);
        }
    }

    public function update(ProductPublishRequest $request, int $id)
    {
        try {
            $product = $this->productPublishService->updateProductPublishedService($request->validated(), $id);
            return Response::SuccessRes(message: 'Product publish updated successfully', data: new ProductPublishResource( $product->fresh())); 
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }
    public function destroy(int $id)
    {
        try {
            $product = $this->productPublishService->deleteProductPublishedService($id);
            return Response::SuccessRes(message: 'Product published deleted successfully', data: null);
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }
}
