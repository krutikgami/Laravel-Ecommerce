<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductPublishRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return match($this->route()->getName())
        {
            PRODUCT_PUBLISHED_CREATE => [
                'draft_id' => 'required|integer|exists:product_drafts,id'
            ],
            PRODUCT_PUBLISHED_UPDATE => [
                'name' => 'sometimes|string|max:255|unique:product_publisheds,name',
                'category_id' => 'sometimes|integer|exists:categories,id',
                'molecules_id'    => 'sometimes|array',
                'images'          => 'sometimes|array',
                'is_assured' => 'sometimes|boolean',
                'is_live' => 'sometimes|boolean',       
                'is_discontinued' => 'sometimes|boolean',
                'is_active' => 'sometimes|boolean'
            ],
            PRODUCT_PUBLISHED_DELETE => [
                'id' => 'required|integer|exists:product_publisheds,id,' . $this->route('product_publish')->id,
            ],
            PRODUCT_PUBLISHED_SHOW => [
                'id' => 'required|integer|exists:product_publisheds,id,' . $this->route('product_publish')->id,
            ],
            default => [],
        };
    }
}
