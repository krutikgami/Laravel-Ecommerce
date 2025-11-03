<?php

namespace App\Services;

use App\Jobs\ProductPublishJob;
use App\Repositories\ProductDraftRepository;
use App\Repositories\ProductPublishRepository;
use Exception;

class ProductPublishService extends BaseService
{
    protected $productPublishRepository;
    protected $productDraftRepository;

    public function __construct(ProductPublishRepository $productPublishRepository,ProductDraftRepository $productDraftRepository)
    {
        $this->productPublishRepository = $productPublishRepository;
        $this->productDraftRepository = $productDraftRepository;
    }

    public function getAllProductPublishedService()
    {
        try {
            return $this->productPublishRepository->all();
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function getProductPublishedByIdService($id)
    {
        try {
            $productPublished = $this->productPublishRepository->find($id);
            if (!$productPublished) {
                throw new Exception("Product Published not found");
            }
            return $productPublished;
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function createProductPublishedService(array $data)
    {
        try {
            $draftIdExists = $this->productPublishRepository->find($data['draft_id']);
            if ($draftIdExists) {
                throw new Exception("Draft ID already exists");
            }
            ProductPublishJob::dispatch($data['draft_id'], auth()->id());
            $this->productDraftRepository->update($data['draft_id'], ['published' => now()]);
            return $draftIdExists;
        } catch (Exception $e) {
            throw $e;
        }
    }
    public function updateProductPublishedService(array $data, int $id)
    {
         try {
            $product = $this->productPublishRepository->find($id);
            
            if (!$product) {
                throw new Exception("Product Published not found.");
            }
            
            $moleculesId = $data['molecules_id'] ?? null;
            $images = $data['images'] ?? null;
            
            unset($data['molecules_id'], $data['images']);
            $data['updated_by_id'] = auth()->id();

            $this->productPublishRepository->update($id, $data);

            if ($moleculesId !== null) {
                $this->productPublishRepository->syncMolecules($product, $moleculesId);
            }
            
            if ($images !== null) {
                $this->productPublishRepository->deleteImages($product);
                foreach ($images as $index => $imageurl) {
                    $this->productPublishRepository->createImage($product, [
                        'image_url' => $imageurl,
                        'position' => $index,
                        'created_by_id' => auth()->id(),
                    ]);
                }
            }

            return $product->fresh(['molecules', 'images']);
        } catch (Exception $e) {
            throw $e;
        }
    }
    public function deleteProductPublishedService(int $id)
    {
        try {
            $deleted = $this->productPublishRepository->delete($id);
            if (!$deleted) {
                throw new Exception("Product Published not found or could not be deleted.");
            }
            return $deleted;
        } catch (Exception $e) {
            throw $e;
        }
    }
}