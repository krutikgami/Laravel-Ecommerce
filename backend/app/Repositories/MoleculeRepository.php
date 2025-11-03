<?php

namespace App\Repositories;
use App\Models\Molecule;
use App\Repositories\BaseRepository;
use App\Repositories\Interfaces\MoleculeInterface;

class MoleculeRepository extends BaseRepository implements MoleculeInterface
{
    public function __construct(Molecule $model)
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
}