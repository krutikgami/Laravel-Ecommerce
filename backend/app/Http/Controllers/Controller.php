<?php

namespace App\Http\Controllers;

use App\Http\Response\Response;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function handleException($e, $id = null)
{
    if ($e instanceof ModelNotFoundException) {
        return Response::ErrorRes(new Exception("Record with ID {$id} not found", 404));
    }

    if ($e instanceof QueryException) {
        return Response::ErrorRes(new Exception("Database query error", 500));
    }

    return Response::ErrorRes(new Exception("Internal server error", 500));
}

}
