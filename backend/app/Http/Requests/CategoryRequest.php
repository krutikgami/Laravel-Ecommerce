<?php

namespace App\Http\Requests;


class CategoryRequest extends BaseRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
       return match($this->route()->getName())
       {
        CATEGORY_CREATE => [
            'name' => 'required|string|max:255|unique:categories,name',
            'is_active' => 'boolean',
        ],
        CATEGORY_UPDATE => [
            'name' => 'sometimes|string|max:255|unique:categories,name,' . $this->route('id'),
            'is_active' => 'sometimes|boolean',
        ],
        default => [],
       };
    }
}
