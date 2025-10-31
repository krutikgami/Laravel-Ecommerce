<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResourceFormat;
use App\Http\Response\Response;
use App\Http\Services\SearchService;
use Illuminate\Http\Request;
use App\Models\Molecule;
use Exception;
use Illuminate\Database\QueryException;

class MoleculeController extends Controller
{
    protected $moleculeModel;
    protected $searchService;
    public function __construct(Molecule $molecule)
    {
        $this->moleculeModel = $molecule;
        $this->searchService = new SearchService('Molecule');
    }
    public function index()
    {
         try {
            $molecules = $this->moleculeModel->whereNull('deleted_at')->get();
            $data = UserResourceFormat::collection($molecules);
            return Response::SuccessRes("Molecule list fetched successfully", $data,200);
        } catch (Exception $e) {
            return Response::ErrorRes($e, 500);
        }
    }

    public function store(UserRequest $request)
    {
        try {
            $requestData = $request->all();
            $requestData['created_by_id'] = auth()->id();
            info(auth()->id());
            $data = $this->moleculeModel->create($requestData);
            if(!$data){
                return Response::ErrorRes(new Exception('Molecule creation failed', 500));
            }
            $filterData = new UserResourceFormat($data);
            return Response::SuccessRes('Molecule created successfully', $filterData, 201);
        } catch (QueryException $e) {
            return Response::ErrorRes($e,500);
        }catch (Exception $e) {
            return Response::ErrorRes($e, 500);
        }
    }

    public function show(string $id)
    {
        try {
            $molecule = $this->moleculeModel->where('id', $id)->whereNull('deleted_at')->firstOrFail();
            $data = new UserResourceFormat($molecule);
            return Response::SuccessRes("Molecule details fetched successfully", $data,200);
        }catch (Exception $e) {
            return Response::ErrorRes($e, 500);
        }
    }

    public function update(Request $request, string $id)
    {
         try {
            $molecule = $this->moleculeModel->where('id', $id)->whereNull('deleted_at')->first();
            $updateData = $request->only(['name', 'is_active']);
            $updateData['updated_by_id'] = auth()->id();
            $molecule->update($updateData);
            $data = new UserResourceFormat($molecule->fresh());
            return Response::SuccessRes("Molecule updated successfully", $data,200);
        }catch (QueryException $e) {
            return Response::ErrorRes($e,500);
        }
        catch (Exception $e) {
            return Response::ErrorRes($e, 500);
        }
    }

    public function destroy(string $id)
    {
        try {
            $molecule = $this->moleculeModel->where('id', $id)->whereNull('deleted_at')->firstOrFail();
            $molecule->update([
                'deleted_at' => now(),
                'updated_by_id' => auth()->id()
            ]);
            $data = new UserResourceFormat($molecule->fresh());
            return Response::SuccessRes("Molecule deleted successfully", $data, 200);
        } catch (Exception $e) {
            return Response::ErrorRes($e, 500);
        }
    }

    public function search(Request $request)
    {
        try {
            $query = $request->input('q', '');
            $filters = [];
            if ($request->has('is_active')) {
                $filters['is_active'] =  $request->input('is_active');
            }
            $results = $this->searchService->search($query, $filters);
            return Response::SuccessRes("Molecule search results fetched successfully", $results, 200);
        } catch (Exception $e) {
           return Response::ErrorRes($e, 500);
        }
    }
}
