<?php

namespace App\Http\Controllers;

use App\Http\Requests\MoleculeRequest;
use App\Http\Resources\UserResourceFormat;
use App\Http\Response\Response;
use App\Http\Services\SearchService;
use App\Services\MoleculeService;
use Exception;

class MoleculeController extends Controller
{
    protected $moleculeService;
    protected $searchService;
    public function __construct(MoleculeService $moleculeService)
    {
        $this->moleculeService = $moleculeService;
        $this->searchService = new SearchService('Molecule');
    }
    public function index()
    {
         try {
            $molecules = $this->moleculeService->getAllMoleculesService();
            $data = UserResourceFormat::collection($molecules);
            return Response::SuccessRes("Molecule list fetched successfully", $data,200);
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function store(MoleculeRequest $request)
    {
        try {
            $requestData = $request->all();
            $data = $this->moleculeService->createMoleculeService($requestData);
            if(!$data){
                return Response::ErrorRes(new Exception('Molecule creation failed', 500));
            }
            $filterData = new UserResourceFormat($data);
            return Response::SuccessRes('Molecule created successfully', $filterData, 201);
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function show(int $id)
    {
        try {
            $molecule = $this->moleculeService->getCategoryByIdService($id);
            $data = new UserResourceFormat($molecule);
            return Response::SuccessRes("Molecule details fetched successfully", $data,200);
        }catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function update(MoleculeRequest $request, int $id)
    {
         try {
            $molecule = $this->moleculeService->updateMoleculeService($request->all(), $id);
            $data = new UserResourceFormat($molecule);
            return Response::SuccessRes("Molecule updated successfully", $data,200);
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function destroy(int $id)
    {
        try {
            $molecule = $this->moleculeService->deleteMoleculeService($id);
            return Response::SuccessRes("Molecule deleted successfully", null, 200);
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    // public function search(Request $request)
    // {
    //     try {
    //         $query = $request->input('q', '');
    //         $filters = [];
    //         if ($request->has('is_active')) {
    //             $filters['is_active'] =  $request->input('is_active');
    //         }
    //         $results = $this->searchService->search($query, $filters);
    //         return Response::SuccessRes("Molecule search results fetched successfully", $results, 200);
    //     } catch (Exception $e) {
    //        return Response::ErrorRes($e, 500);
    //     }
    // }
}
