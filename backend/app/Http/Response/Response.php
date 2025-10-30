<?php
namespace App\Http\Response;

use Illuminate\Http\JsonResponse;
use Exception;

class Response extends JsonResponse{

    public static function SuccessRes(string $message,mixed $data = null,int $status = 200){
        return new JsonResponse([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $status);
    }

    public static function ErrorRes(Exception $e,int $status = 500){
        $safeMessage = $e->getCode() === 500 ? 'An unexpected error occurred. Please try again later.' : $e->getMessage();
        return new JsonResponse([
            'success' => false,
            'message' => $safeMessage,
        ],$e->getCode() ?: $status);
    }
}