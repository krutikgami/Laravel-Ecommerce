<?php

namespace App\Http\Controllers;

use App\Http\Response\Response;
use Illuminate\Http\Request;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
     public function register(Request $request)
    {
        try {
          $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
          ]);

            $data['password'] = Hash::make($data['password']);
            $user = User::create($data);

            return Response::SuccessRes(message: 'User registered successfully', data: $user);
        }catch(ValidationException $ve) {
            return Response::ErrorRes($ve,422);
        }catch (Exception $e) {
            return Response::ErrorRes($e,500);
        }
        
    }
    public function login(Request $request)
    {
        try {
            $data = $request->validate([
                'email' => 'required|email',
                'password' => 'required'
            ]);

            $user = User::where('email', $data['email'])->first();

            if (! $user || ! Hash::check($data['password'], $user->password)) {
                return response()->json(['message' => 'Invalid credentials'], 401);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return Response::SuccessRes(message: 'User logged in successfully', data: [
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $user,
            ]);
        }catch(ValidationException $ve) {
            return Response::ErrorRes($ve,422);
        } 
        catch (Exception $e) {
            return Response::ErrorRes($e,500);
        }    
        
    }

    public function logout(Request $request)
    {
        try {
            $token = null;

            $authorizationHeader = $request->header('Authorization');
            if ($authorizationHeader && str_starts_with($authorizationHeader, 'Bearer ')) {
                $token = substr($authorizationHeader, 7);
            }

            if ($token) {
                $accessToken = PersonalAccessToken::findToken($token);
                if ($accessToken) {
                    $accessToken->delete(); 
                }
            }
            return Response::SuccessRes(message: 'Logged out successfully');
        } catch (Exception $e) {
        return Response::ErrorRes($e,500);
        }
    
    }
}
