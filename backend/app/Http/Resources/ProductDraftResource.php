<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductDraftResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return match ($request->route()->getName()) {
            PRODUCT_DRAFT_INDEX => [
                'id' => $this['id'],
                'name' => $this['name'],
                'ws_code' => $this['ws_code'],
                'combination' => $this['combination'],
                'is_active' => $this['is_active'],
                'is_live' => $this['is_live'],
                'is_discontinued' => $this['is_discontinued'],
                'is_assured' => $this['is_assured'],
                'category_id' => $this['category_id'],
                'created_at' => $this['created_at'],
            ],
            PRODUCT_DRAFT_CREATE => [
                'id' => $this->id,
                'name' => $this->name,
                'ws_code' => $this->ws_code,
            ],
            PRODUCT_DRAFT_SHOW => [
                'id' => $this->id,
                'name' => $this->name,
                'ws_code' => $this->ws_code,
                'category' => optional($this->category)->name,
                'images' => $this->images->map(function ($image) {
                    return [
                        'id' => $image->id,
                        'url' => $image->image_url,
                    ];
                }),
                'combination' => $this->combination,
                'is_assured' => $this->is_assured,
                'is_live' => $this->is_live,
                'is_discontinued' => $this->is_discontinued,
                'is_active' => $this->is_active,
                'published_at' => $this->published_at,
                'created_at' => $this->created_at,
                'updated_at' => $this->updated_at,
            ],
            PRODUCT_DRAFT_UPDATE => [
                'id' => $this->id,
                'name' => $this->name,
                'ws_code' => $this->ws_code,
            ],
            PRODUCT_DRAFT_DELETE => [
                'id' => $this->id,
            ],
            default => [],
        };
    }
}