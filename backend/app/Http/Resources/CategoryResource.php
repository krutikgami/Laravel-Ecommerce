<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return match ($request->route()->getName()) {
            CATEGORY_INDEX    => [
                'id' => $this['id'],
                'name' => $this['name'],
                'is_active' => $this['is_active'],
                'created_at' => $this['created_at'],
            ],
            CATEGORY_CREATE    => [
                'id' => $this->id,
                'name' => $this->name,
                'is_active' => $this->is_active,
            ],

            CATEGORY_SHOW   => [
                'id' => $this->id,
                'name' => $this->name,
                'is_active' => $this->is_active,
                'created_by' => optional($this->createdBy)->name,
                'updated_by' => optional($this->updatedBy)->name,
                'created_at' => $this->created_at,
                'updated_at' => $this->updated_at,
            ],
            CATEGORY_UPDATE    => [
                'id' => $this->id,
                'name' => $this->name,
                'is_active' => $this->is_active,
            ],
            CATEGORY_DELETE  => [
                'id' => $this->id,
            ],
            default => [],
        };
    }
}
