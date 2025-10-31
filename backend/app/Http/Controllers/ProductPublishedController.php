<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResourceFormat;
use App\Http\Response\Response;
use App\Jobs\ProductPublishJob;
use App\Models\ProductDraft;
use App\Models\ProductPublished;
use Dotenv\Exception\ValidationException;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ProductPublishedController extends Controller
{
    protected $productPublishedModel;
    public function __construct(ProductPublished $productPublished)
    {
        $this->productPublishedModel = $productPublished;
    }
    public function index()
    {
        $products = $this->productPublishedModel->whereNull('deleted_at')->get();
        $data = UserResourceFormat::collection($products);
        return Response::SuccessRes(message: 'Product published list fetched successfully', data: $data);
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
            'draft_id' => 'required|exists:product_drafts,id',
        ]);

        $draftId = $request->draft_id;
        
        $productPublishedExists = ProductPublished::where('product_draft_id', $draftId)->first();
        if ($productPublishedExists) {
            return Response::ErrorRes(new Exception("Product already published for draft ID: " . $draftId));
        }
        ProductPublishJob::dispatch(draftId : $draftId, created_by_id: auth()->id());
        ProductDraft::where('id', $draftId)->update([
            'published_at' => now(),
        ]);

        info("Publish job queued for draft ID: $draftId");
        return Response::SuccessRes(message: 'Product publish job queued successfully', data: ['draft_id' => $draftId]);
        } catch (Exception $e) {
           return Response::ErrorRes($e,500);
        }
    }

    public function show(string $id)
    {
        try {
            $product = $this->productPublishedModel
                ->with(['draft.images', 'draft.molecules'])
                ->where('id', $id)
                ->whereNull('deleted_at')
                ->firstOrFail();
            info($product->toArray());
            $data =  new UserResourceFormat($product);
            return Response::SuccessRes(message: 'Product publish details fetched successfully', data: $data);
        }catch (Exception $e) {
            return $this->handleException($e, $id);
        }
    }

  public function update(Request $request, string $id)
{
    try {
        // Find product draft (ensure not deleted)
        $product = $this->productPublishedModel->where('id', $id)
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
        $product->molecules()->detach();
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

        return Response::SuccessRes(message: 'Product publish updated successfully', data: $product->fresh()); 
    }catch(ValidationException $ve) {
            return Response::ErrorRes($ve,422);
    }
     catch (ModelNotFoundException $e) {
       return Response::ErrorRes($e,404);
    } catch (Exception $e) {
        return Response::ErrorRes($e,500);
    }
}
    
    public function destroy(string $id)
    {
        try {
            $product = $this->productPublishedModel->findOrFail($id);
            $product->update(['deleted_at' => now()]);
            return Response::SuccessRes(message: 'Product published deleted successfully', data: new UserResourceFormat($product->fresh()));
        } catch (Exception $e) {
            return Response::ErrorRes($e,500);
        }
    }
}
