<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class AuthRequest extends FormRequest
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
    // public function rules(): array
    // {
    //     switch (true) {

    //         case $this->is('api/product-drafts'):
    //             switch ($this->method()) {
    //                 case 'POST':
    //                     return [
    //                         'name' => 'required|string|max:255',
    //                         'category_id' => 'nullable|integer|exists:categories,id',
    //                         'molecules_id'    => 'nullable|array',
    //                         'molecules_id.*'  => 'exists:molecules,id',
    //                         'images'          => 'nullable|array',
    //                         'images.*'        => 'image|mimes:jpeg,png,jpg,webp|max:2048',
    //                         'is_assured' => 'boolean',
    //                         'is_live' => 'boolean',
    //                         'is_discontinued' => 'boolean',
    //                         'is_active' => 'boolean'
    //                     ];
    //                 case 'GET':
    //                     return [
    //                         'search' => 'nullable|string|max:255',
    //                         'category_id' => 'nullable|integer|exists:categories,id',
    //                         'is_active' => 'nullable|boolean'
    //                     ];
    //                 default:
    //                     return [];
    //             }

    //         case $this->is('api/product-drafts/*'):
    //             switch ($this->method()) {
    //                 case 'PUT':
    //                     return [
    //                         'name' => 'sometimes|string|max:255',
    //                         'category_id' => 'nullable|integer|exists:categories,id',
    //                         'molecules_id'    => 'nullable|array',
    //                         'molecules_id.*'  => 'exists:molecules,id',
    //                         'images'          => 'nullable|array',
    //                         'images.*'        => 'image|mimes:jpeg,png,jpg,webp|max:2048',
    //                         'is_assured' => 'boolean',
    //                         'is_live' => 'boolean',
    //                         'is_discontinued' => 'boolean',
    //                         'is_active' => 'boolean'
    //                     ];
    //                 case 'DELETE':
    //                     return [
    //                         'id' => 'required|integer|exists:product_drafts,id',
    //                     ];
    //                 case 'GET':
    //                     return [
    //                         'id' => 'required|integer|exists:product_drafts,id',
    //                     ];
    //                 default:
    //                     return [];
    //             }

    //         case $this->is('api/product-published'):
    //             switch ($this->method()) {
    //                 case 'POST':
    //                     return [
    //                         'product_draft_id' => 'required|integer|exists:product_drafts,id',
    //                         'name' => 'required|string|max:255',
    //                         'ws_code' => 'required|string|max:5|unique:product_published,ws_code',
    //                         'category_id' => 'required|integer|exists:categories,id',
    //                         'molecules_id'    => 'nullable|array',
    //                         'molecules_id.*'  => 'exists:molecules,id',
    //                         'images'          => 'nullable|array',
    //                         'images.*'        => 'image|mimes:jpeg,png,jpg,webp|max:2048',
    //                         'is_assured' => 'boolean',
    //                         'is_live' => 'boolean',
    //                         'is_discontinued' => 'boolean',
    //                         'is_active' => 'boolean',
    //                     ];
    //                 default:
    //                     return [];
    //             }

    //         case $this->is('api/product-published/*'):
    //             switch ($this->method()) {
    //                 case 'PUT':
    //                     return [
    //                         'name' => 'sometimes|string|max:255',
    //                         'category_id' => 'nullable|integer|exists:categories,id',
    //                         'molecules_id'    => 'nullable|array',
    //                         'molecules_id.*'  => 'exists:molecules,id',
    //                         'images'          => 'nullable|array',
    //                         'images.*'        => 'image|mimes:jpeg,png,jpg,webp|max:2048',
    //                         'is_assured' => 'boolean',
    //                         'is_live' => 'boolean',
    //                         'is_discontinued' => 'boolean',
    //                         'is_active' => 'boolean',
    //                     ];
    //                 case 'DELETE':
    //                 case 'GET':
    //                     return [
    //                         'id' => 'required|integer|exists:product_published,id',
    //                     ];
    //                 default:
    //                     return [];
    //             }

    //         case $this->is('api/categories'):
    //             switch ($this->method()) {
    //                 // case 'POST':
    //                 //     return [
    //                 //         'name' => 'required|string|max:100|unique:categories,name',
    //                 //         'description' => 'nullable|string',
    //                 //         'is_active' => 'boolean',
    //                 //     ];
    //                 default:
    //                     return [];
    //             }

    //         case $this->is('api/categories/*'):
    //             switch ($this->method()) {
    //                 // case 'PUT':
    //                 //     return [
    //                 //         'name' => 'sometimes|string|max:100|unique:categories,name,' . $this->route('id'),
    //                 //         'description' => 'nullable|string',
    //                 //         'is_active' => 'boolean',
    //                 //     ];
    //                 case 'DELETE':
    //                 case 'GET':
    //                     return [
    //                         'id' => 'required|integer|exists:categories,id',
    //                     ];
    //                 default:
    //                     return [];
    //             }

    //         case $this->is('api/molecules'):
    //             switch ($this->method()) {
    //                 case 'POST':
    //                     info('Molecule POST validation');
    //                     return [
    //                         'name' => 'required|string|max:255|unique:molecules,name',
    //                         'is_active' => 'boolean',
    //                     ];
    //                 default:
    //                     return [];
    //             }

    //         case $this->is('api/molecules/*'):
    //             switch ($this->method()) {
    //                 case 'PUT':
    //                     return [
    //                         'name' => 'sometimes|string|max:255|unique:molecules,name,' . $this->route('id'),
    //                         'is_active' => 'boolean',
    //                     ];
    //                 case 'DELETE':
    //                 case 'GET':
    //                     return [
    //                         'id' => 'required|integer|exists:molecules,id',
    //                     ];
    //                 default:
    //                     return [];
    //             }

    //         default:
    //             return [];
    //     }
    // }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}
