<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequest;
use App\Http\Resources\AuthResource;
use App\Http\Resources\UserResourceFormat;
use App\Http\Response\Response;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Exception;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(AuthRequest $request)
    {
        try {
            $user = $this->authService->registerService($request->validated());
            return Response::SuccessRes('User registered successfully', new AuthResource($user));
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function login(AuthRequest $request)
    {
        try {
            $loginData = $this->authService->loginService($request->validated());
            return Response::SuccessRes('User logged in successfully', new AuthResource((object)$loginData));
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }

    public function logout(Request $request)
    {
        try {
            $this->authService->logoutService($request);
            return Response::SuccessRes(message: 'Logged out successfully');
        } catch (Exception $e) {
            return $this->handleException($e);
        }
    }
}
