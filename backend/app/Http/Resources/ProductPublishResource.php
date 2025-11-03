<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductPublishResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return match ($request->route()->getName()) {
            PRODUCT_PUBLISHED_INDEX => [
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
            PRODUCT_PUBLISHED_CREATE => [
                'id' => $this->id,
                'name' => $this->name,
                'ws_code' => $this->ws_code,
            ],
            PRODUCT_PUBLISHED_SHOW => [
                'id' => $this->id,
                'product_draft_id' => $this->product_draft_id,
                'name' => $this->name,
                'ws_code' => $this->ws_code,
                'category' => optional($this->category)->name,
                'combination' => $this->combination,
                'is_assured' => $this->is_assured,
                'is_live' => $this->is_live,
                'is_discontinued' => $this->is_discontinued,
                'is_active' => $this->is_active,
                'created_at' => $this->created_at,
                'images' => optional($this->draft->images)->map(function ($image) {
                    return [
                        'id' => $image->id,
                        'url' => $image->image_url,
                    ];
                }),
            ],
            PRODUCT_PUBLISHED_UPDATE => [
                'id' => $this->id,
                'name' => $this->name,
                'ws_code' => $this->ws_code,
            ],
            PRODUCT_PUBLISHED_DELETE => [
                'id' => $this->id,
            ],
            default => [],
        };
    }
}