<?php

namespace App\Services;
use App\Repositories\ProductDraftRepository;
use Exception;

class ProductDraftService extends BaseService
{
    protected $productDraftRepository;

    public function __construct(ProductDraftRepository $productDraftRepository)
    {
        $this->productDraftRepository = $productDraftRepository;
    }

    public function getAllProductDraftsService()
    {
        try {
            return $this->productDraftRepository->all();
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function getProductDraftByIdService($id)
    {
        try {
            $productDraft = $this->productDraftRepository->find($id);
            if (!$productDraft) {
                throw new Exception("Product Draft not found");
            }
            return $productDraft;
        } catch (Exception $e) {
            throw $e;
        }
    }

   

    public function createProductDraftService(array $data)
    {
        try {
            $data['created_by_id'] = auth()->id();
            $moleculesId = $data['molecules_id'] ?? [];
            $images = $data['images'] ?? [];
            
            unset($data['molecules_id'], $data['images']);

            $data['ws_code'] = str_pad(rand(0, 99999), 5, '0', STR_PAD_LEFT);
            
            $product = $this->productDraftRepository->create($data);
            
            if (!empty($moleculesId)) {
                $this->productDraftRepository->syncMolecules($product, $moleculesId);
            }

            if (!empty($images)) {
                foreach ($images as $index => $imageurl) {
                    $this->productDraftRepository->createImage($product, [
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

    public function updateProductDraftService(array $data, int $id)
    {
        try {

            $product = $this->productDraftRepository->find($id);
            
            if (!$product) {
                throw new Exception("Product Draft not found.");
            }
            
            $moleculesId = $data['molecules_id'] ?? null;
            $images = $data['images'] ?? null;
            
            unset($data['molecules_id'], $data['images']);
            $data['updated_by_id'] = auth()->id();
            
            $this->productDraftRepository->update($id, $data);
            
            if ($moleculesId !== null) {
                $this->productDraftRepository->syncMolecules($product, $moleculesId);
            }
            
            if ($images !== null) {
                $this->productDraftRepository->deleteImages($product);
                foreach ($images as $index => $imageurl) {
                    $this->productDraftRepository->createImage($product, [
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
    public function deleteProductDraftService(int $id)
    {
        try {
            $deleted = $this->productDraftRepository->delete($id);
            if (!$deleted) {
                throw new Exception("Product Draft not found.");
            }
            return $deleted;
        } catch (Exception $e) {
            throw $e;
        }
    }

}