<?php

namespace App\Repositories;
use App\Models\ProductDraft;
use App\Repositories\BaseRepository;
use App\Repositories\Interfaces\ProductDraftInterface;

class ProductDraftRepository extends BaseRepository implements ProductDraftInterface
{
    public function __construct(ProductDraft $model)
    {
        parent::__construct($model);
    }

    public function all()
    {
        return $this->model->with(['category', 'molecules', 'images'])->get();
    }

    public function find($id)
    {
        return $this->model->with(['category', 'molecules', 'images'])->find($id);
    }

    public function create(array $data)
    {
        info('Creating product draft');
        $draft = $this->model->create($data);
        info('Product draft created successfully');
        return $draft;
    }

    public function update($id, array $data)
    {
        $record = $this->find($id);
        if ($record) {
            $record->update($data);
            return $record;
        }
        return null;
    }

    public function delete($id)
    {
        $record = $this->find($id);
        if ($record) {
            return $record->delete();
        }
        return false;
    }

    public function syncMolecules(ProductDraft $product, array $moleculesId)
    {
        return $product->syncMolecules($moleculesId);
    }

    public function deleteImages(ProductDraft $product)
    {
        return $product->images()->delete();
    }

    public function createImage(ProductDraft $product, array $data)
    {
        return $product->createImage($data);
    }
}