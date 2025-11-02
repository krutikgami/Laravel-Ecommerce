<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductDraftRequest extends FormRequest
{
  
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
       return match($this->route()->getName())
       {
        PRODUCT_DRAFT_CREATE => [
            'name' => 'required|string|max:255|unique:product_drafts,name',
            'category_id' => 'nullable|integer|exists:categories,id',
            'molecules_id'    => 'nullable|array',
            'images'          => 'nullable|array',
            'is_assured' => 'boolean',
            'is_live' => 'boolean',
            'is_discontinued' => 'boolean',
            'is_active' => 'boolean'
        ],
        PRODUCT_DRAFT_UPDATE => [
            'name' => 'sometimes|string|max:255|unique:product_drafts,name,',
            'category_id' => 'sometimes|integer|exists:categories,id',
            'molecules_id'    => 'sometimes|array',
            'images'          => 'sometimes|array',
            'is_assured' => 'sometimes|boolean',
            'is_live' => 'sometimes|boolean',       
            'is_discontinued' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean'
        ],
        PRODUCT_DRAFT_DELETE => [
            'id' => 'required|integer|exists:product_drafts,id,' . $this->route('product_draft')->id,
        ],
        PRODUCT_DRAFT_SHOW => [
            'id' => 'required|integer|exists:product_drafts,id,' . $this->route('product_draft')->id,
        ],
        default => [],
       };
    }
}
