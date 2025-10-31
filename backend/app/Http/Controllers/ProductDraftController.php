<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResourceFormat;
use App\Http\Response\Response;
use App\Models\ProductDraft;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProductDraftController extends Controller
{
    protected $productDraftModel;
    public function __construct(ProductDraft $productDraft)
    {
        $this->productDraftModel = $productDraft;
    }
   
    public function index() {
         try {
            $products = $this->productDraftModel
                ->whereNull('deleted_at')
                ->get();

            $data = UserResourceFormat::collection($products);
           return Response::SuccessRes(message: 'Product draft list fetched successfully', data: $data);
        } catch (Exception $e) {
            return Response::ErrorRes($e,500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        try {
            $product = $this->productDraftModel->create([
            'name' => $request->name,
            'ws_code' => str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT),
            'category_id' => $request->category_id,
            'is_assured' => $request->is_assured ?? false,
            'is_live' => $request->is_live ?? false,
            'is_discontinued' => $request->is_discontinued ?? false,
            'is_active' => $request->is_active ?? false,
            'created_by_id' => auth()->id(),
        ]);
        if ($request->has('molecules_id')) {
            $product->syncMolecules($request->molecules_id);
        }
        if ($request->has('images')) {
            foreach ($request->images as $index => $imageurl) {
                $product->images()->create([
                    'image_url' => $imageurl,
                    'position' => $index,
                    'created_by_id' => auth()->id(),
                ]);
            }
        }
         $filterData = new UserResourceFormat($product->fresh());
         return Response::SuccessRes(message: 'Product draft created successfully', data: $filterData);
        }catch(ValidationException $ve) {
            return Response::ErrorRes($ve,422);
        }
         catch (Exception $e) {
            return Response::ErrorRes($e,500);
        }
        
    }

    public function show(string $id)
    {
      try {
            $product = $this->productDraftModel
                ->with(['images', 'molecules'])
                ->where('id', $id)
                ->whereNull('deleted_at')
                ->firstOrFail();
            $data = new UserResourceFormat($product);
            return Response::SuccessRes(message: 'Product draft details fetched successfully', data: $data);
        } catch (Exception $e) {
           return Response::ErrorRes($e,500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, string $id)
{
    try {
        // Find product draft (ensure not deleted)
        $product = $this->productDraftModel->where('id', $id)
            ->whereNull('deleted_at')
            ->firstOrFail();

        // Update main fields
        $product->update([
            'name' => $request->name ?? $product->name,
            'category_id' => $request->category_id ?? $product->category_id,
            'is_assured' => $request->is_assured ?? $product->is_assured,
            'is_live' => $request->is_live ?? $product->is_live,
            'is_discontinued' => $request->is_discontinued ?? $product->is_discontinued,
            'is_active' => $request->is_active ?? $product->is_active,
            'updated_by_id' => auth()->id(),
        ]);

        // Update molecule relations
        // $product->molecules()->detach();
        if ($request->has('molecules_id')) {
            $product->syncMolecules($request->molecules_id);
        }

        if ($request->has('images')) {
            $product->images()->delete();
            foreach ($request->images as $index => $imageurl) {
                $product->images()->create([
                    'image_url' => $imageurl,
                    'position' => $index,
                    'created_by_id' => auth()->id(),
                ]);
            }
        }

        // $filterData = new UserResourceFormat($product);

        return Response::SuccessRes(message: 'Product draft updated successfully', data: $product->fresh()); 
    }catch(ValidationException $ve) {
            return Response::ErrorRes($ve,422);
    }
     catch (ModelNotFoundException $e) {
       return Response::ErrorRes($e,404);
    } catch (Exception $e) {
        return Response::ErrorRes($e,500);
    }
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $product = $this->productDraftModel->findOrFail($id);
            $product->delete();
            return Response::SuccessRes(message: 'Product draft deleted successfully', data: new UserResourceFormat($product->fresh()));
        } catch (Exception $e) {
            return Response::ErrorRes($e,500);
        }
    }
}
