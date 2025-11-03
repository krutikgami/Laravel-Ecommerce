<?php

namespace App\Services;
use App\Repositories\MoleculeRepository;
use Exception;

class MoleculeService extends BaseService
{
    protected $moleculeRepository;

    public function __construct(MoleculeRepository $moleculeRepository)
    {
        $this->moleculeRepository = $moleculeRepository;
    }

    public function getAllMoleculesService()
    {
        try {
            return $this->moleculeRepository->all();
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function getCategoryByIdService($id)
    {
        try {
            $molecule = $this->moleculeRepository->find($id);
            if (!$molecule) {
                throw new Exception("Molecule not found");
            }
            return $molecule;
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function createMoleculeService(array $data)
    {
        try {
            $data['created_by_id'] = auth()->id();
            return $this->moleculeRepository->create($data);
        } catch (Exception $e) {
            throw $e;
        }
    }
    public function updateMoleculeService(array $data, int $id)
    {
        try {
            $data['updated_by_id'] = auth()->id();
            $molecule = $this->moleculeRepository->update($id, $data);
            if (!$molecule) {
                throw new Exception("Molecule not found.");
            }
            return $molecule;
        } catch (Exception $e) {
            throw $e;
        }
    }
    public function deleteMoleculeService(int $id)
    {
        try {
            $deleted = $this->moleculeRepository->delete($id);
            if (!$deleted) {
                throw new Exception("Molecule not found.");
            }
            return $deleted;
        } catch (Exception $e) {
            throw $e;
        }
    }
}