<?php

namespace App\Repositories;
use App\Models\ProductPublished;
use App\Repositories\BaseRepository;
use App\Repositories\Interfaces\ProductPublishInterface;
class ProductPublishRepository extends BaseRepository implements ProductPublishInterface
{
    public function __construct(ProductPublished $model)
    {
        parent::__construct($model);
    }
    public function all()
    {
        return $this->model->all();
    }

    public function find($id)
    {
        return $this->model->find($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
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

   public function syncMolecules(ProductPublished $product, array $moleculesId)
    {
        return $product->molecules()->sync($moleculesId);
    }

    public function deleteImages(ProductPublished $product)
    {
        return $product->images()->delete();
    }

    public function createImage(ProductPublished $product, array $data)
    {
        return $product->createImage($data);
    }
}