<?php

namespace App\Http\Controllers;

use App\Http\Requests\MoleculeRequest;
use App\Http\Resources\MoleculeResource;
use App\Http\Resources\UserResourceFormat;
use App\Http\Response\Response;
use App\Http\Services\SearchService;
use App\Services\MoleculeService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MoleculeController extends Controller
{
    protected $moleculeService;
    protected $searchService;
    public function __construct(MoleculeService $moleculeService)
    {
        $this->moleculeService = $moleculeService;
        $this->searchService = new SearchService('Molecule');
    }
    public function index(Request $request)
    {
         try {
            // info('MoleculeController index called');
            $query = $request->input('q', '');
            $filters = [];
            if ($request->has('is_active')) {
                $filters['is_active'] =  $request->input('is_active');
            }
            $results = $this->searchService->search($query, $filters);
            // dd($results);
            // $results = $this->moleculeService->getAllMoleculesService();
            // info('Reached to here');
            return Response::SuccessRes("Molecule list fetched successfully",  $results,200);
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
            return Response::SuccessRes('Molecule created successfully', new MoleculeResource($filterData), 201);
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function show(int $id)
    {
        try {
            $molecule = $this->moleculeService->getCategoryByIdService($id);
            $data = new UserResourceFormat($molecule);
            return Response::SuccessRes("Molecule details fetched successfully", new MoleculeResource($data),200);
        }catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function update(MoleculeRequest $request, int $id)
    {
         try {
            $molecule = $this->moleculeService->updateMoleculeService($request->all(), $id);
            $data = new UserResourceFormat($molecule);
            return Response::SuccessRes("Molecule updated successfully", new MoleculeResource($data),200);
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function destroy(int $id)
    {
        try {
            $molecule = $this->moleculeService->deleteMoleculeService($id);
            return Response::SuccessRes("Molecule deleted successfully", 200);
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
