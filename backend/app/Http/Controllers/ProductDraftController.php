<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResourceFormat;
use App\Http\Response\Response;
use App\Models\ProductDraft;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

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
            return response()->json([
                'message' => 'Product drafts fetched successfully',
                'data' => $data,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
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
    public function store(Request $request)
    {
        $product = $this->productDraftModel->create([
            'name' => $request->name,
            'ws_code' => str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT),
            'category_id' => $request->category_id,
            'is_assured' => $request->is_assured ?? false,
            'is_live' => $request->is_live ?? false,
            'is_discontinued' => $request->is_discontinued ?? false,
            'is_active' => $request->is_active ?? false,
            'created_by_id' => 1
        ]);
        if ($request->has('molecules_id')) {
            $product->syncMolecules($request->molecules_id);
        }
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('product_images', 'public');
                $product->images()->create([
                    'image_url' => $path,
                    'position' => $index,
                ]);
            }
        }
         $filterData = new UserResourceFormat($product->fresh());
        return response()->json([
            'message' => 'Successfully created Product Draft',
            'data' => $filterData,
        ], 201);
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
            return response()->json([
                'message' => 'Product draft details fetched successfully',
                'data' => $data,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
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
            'updated_by_id' => 1,
        ]);

        // Update molecule relations
        if ($request->has('molecules_id')) {
            $product->syncMolecules($request->molecules_id);
        }

        // Handle image updates (append new ones)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('product_images', 'public');
                $product->images()->create([
                    'image_url' => $path,
                    'position' => $index,
                    'updated_by_id' => 1,
                ]);
            }
        }

        // Refresh product with latest relations
        $filterData = new UserResourceFormat($product->fresh(['category', 'images', 'molecules']));

        return response()->json([
            'message' => 'Product draft updated successfully',
            'data' => $filterData,
        ], 200);
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'message' => 'Product draft not found',
        ], 404);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'An error occurred while updating the product draft',
            'error' => $e->getMessage(),
        ], 500);
    }
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $product = $this->productDraftModel->findOrFail($id);
            $product->update(['deleted_at' => now()]);
            return response()->json([
                'message' => 'Product draft deleted successfully',
                'data' => new UserResourceFormat($product->fresh()),
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
