<?php

namespace App\Services;

use App\Repositories\AuthRepository;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use Exception;

class AuthService extends BaseService
{
    protected $authRepo;

    public function __construct(AuthRepository $authRepository)
    {
        $this->authRepo = $authRepository;
    }

    public function registerService(array $data)
    {
        try {
            $data['password'] = Hash::make($data['password']);
            $user = $this->authRepo->register($data);
            return $user;
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function loginService(array $data)
    {
        try {
            $user = $this->authRepo->login($data);
            if (! $user) {
                throw new Exception('Invalid credentials', 401);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $user
            ];
        } catch (Exception $e) {
            throw $e;
        }
    }

    public function logoutService($request)
    {
        try {
            $authorizationHeader = $request->header('Authorization');

            if ($authorizationHeader && str_starts_with($authorizationHeader, 'Bearer ')) {
                $token = substr($authorizationHeader, 7);
                $accessToken = PersonalAccessToken::findToken($token);
                if ($accessToken) {
                    $accessToken->delete();
                }
            }
        } catch (Exception $e) {
            throw $e;
        }
    }
}
