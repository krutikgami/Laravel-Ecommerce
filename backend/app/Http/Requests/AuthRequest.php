<?php

namespace App\Http\Requests;


class AuthRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */



    public function rules()
    {
        return match ($this->route()->getName()) {
            AUTH_LOGIN => [
                'email' => 'required|email|exists:users,email',
                'password' => 'required|min:6',
            ],
            AUTH_REGISTER => [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6',
            ],
            default => [],
        };
    }
}
