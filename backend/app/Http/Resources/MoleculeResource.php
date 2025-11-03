<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MoleculeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return match ($request->route()->getName()) {
            MOLECULE_INDEX => [
                'id' => $this->id,
                'name' => $this->name,
                'is_active' => $this->is_active,
                'created_at' => $this->created_at,
            ],
            MOLECULE_CREATE => [
                'id' => $this->id,
                'name' => $this->name,
                'is_active' => $this->is_active,
                'created_at' => $this->created_at,
            ],
            MOLECULE_SHOW => [
                'id' => $this->id,
                'name' => $this->name,
                'is_active' => $this->is_active,
                'created_by' => optional($this->createdBy)->name,
                'updated_by' => optional($this->updatedBy)->name,
                'created_at' => $this->created_at,
                'updated_at' => $this->updated_at,
            ],
            MOLECULE_UPDATE => [
                'id' => $this->id,
                'name' => $this->name,
                'is_active' => $this->is_active,
            ],
            MOLECULE_DELETE => [
                'id' => $this->id,
            ],
            default => [],
        };
    }
}