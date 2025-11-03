<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductDraftRequest;
use App\Http\Resources\ProductDraftResource;
use App\Http\Resources\UserResourceFormat;
use App\Http\Response\Response;
use App\Http\Services\SearchService;
use App\Models\ProductDraft;
use App\Services\ProductDraftService;
use Exception;
use Illuminate\Http\Request;

class ProductDraftController extends Controller
{
    protected $productDraftService;
    protected $searchService;
    public function __construct(ProductDraftService $productDraftService)
    {
        $this->productDraftService = $productDraftService;
        $this->searchService = new SearchService('ProductDraft');
    }
   
    public function index(Request $request) {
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
            return Response::SuccessRes(message: 'Product draft list fetched successfully', data:  ProductDraftResource::collection($results));
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function store(ProductDraftRequest $request)
    {
        try {
            $product = $this->productDraftService->createProductDraftService($request->validated());
            return Response::SuccessRes(message: 'Product draft created successfully', data: new ProductDraftResource($product));
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function show(int $id)
    {
      try {
            $product = $this->productDraftService->getProductDraftByIdService($id);
            return Response::SuccessRes(message: 'Product draft details fetched successfully', data: new ProductDraftResource((object)$product));
        } catch (Exception $e) {
           return $this->handleException($e);
        }
    }

    public function update(ProductDraftRequest $request, int $id)
    {
        try {
            $product = $this->productDraftService->updateProductDraftService($request->validated(), $id);
            return Response::SuccessRes(message: 'Product draft updated successfully', data: new ProductDraftResource($product->fresh()));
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
