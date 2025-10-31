<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResourceFormat extends JsonResource
{
    public function toArray(Request $request)
    {
        switch (true) {

            case $request->is('api/categories'):
                switch ($request->method()) {
                    case 'GET': 
                        return [
                            'id' => $this->id,
                            'name' => $this->name,
                            'is_active' => $this->is_active,
                            'created_at' => $this->created_at,
                            'updated_at' => $this->updated_at,
                        ];
                    case 'POST': 
                        return [
                            'id' => $this->id,
                            'name' => $this->name,
                            'is_active' => $this->is_active
                        ];
                    default:
                        return [];
                }

            case $request->is('api/categories/*'):
                switch ($request->method()) {
                    case 'GET':
                        return [
                            'id' => $this->id,
                            'name' => $this->name,
                            'is_active' => $this->is_active,
                            'created_by' => optional($this->createdBy)->name,
                            'updated_by' => optional($this->updatedBy)->name,
                            'created_at' => $this->created_at,
                            'updated_at' => $this->updated_at,
                        ];
                    case 'PUT':
                        return [
                            'id' => $this->id,
                            'name' => $this->name,
                            'is_active' => $this->is_active
                        ];
                    case 'DELETE':
                        return [
                            'id' => $this->id
                        ];
                    default:
                        return [];
                }

            case $request->is('api/molecules'):
                switch ($request->method()) {
                    case 'GET': 
                        return [
                            'id' => $this->id,
                            'name' => $this->name,
                            'is_active' => $this->is_active,
                            'created_at' => $this->created_at,
                        ];
                    case 'POST':
                        return [
                            'id' => $this->id,
                            'name' => $this->name,
                            'is_active' => $this->is_active,
                            'created_at' => $this->created_at,
                        ];
                    default:
                        return [];
                }

            case $request->is('api/molecules/*'):
                switch ($request->method()) {
                    case 'GET':
                        return [
                            'id' => $this->id,
                            'name' => $this->name,
                            'is_active' => $this->is_active,
                            'created_by' => optional($this->createdBy)->name,
                            'updated_by' => optional($this->updatedBy)->name,
                            'created_at' => $this->created_at,
                            'updated_at' => $this->updated_at,
                        ];
                    case 'PUT':
                        return [
                            'id' => $this->id,
                            'name' => $this->name,
                            'is_active' => $this->is_active
                        ];
                    case 'DELETE':
                        return [
                            'id' => $this->id
                        ];
                    default:
                        return [];
                }

            case $request->is('api/product-drafts'):
                switch ($request->method()) {
                    case 'GET':
                        return [
                            'id' => $this->id,
                            'name' => $this->name,
                            'ws_code' => $this->ws_code,
                            'is_active' => $this->is_active,
                            'is_live' => $this->is_live,
                            'category' => optional($this->category)->name,
                            'created_at' => $this->created_at,
                        ];
                    case 'POST':
                        return [
                            'id' => $this->id,
                            'name' => $this->name,
                            'ws_code' => $this->ws_code
                        ];
                    default:
                        return [];
                }

            case $request->is('api/product-drafts/*'):
                switch ($request->method()) {
                    case 'GET':
                        return [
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
                        ];
                    case 'PUT':
                        return [
                            'id' => $this->id,
                            'name' => $this->name,
                            'ws_code' => $this->ws_code
                        ];
                    case 'DELETE':
                        return [
                            'id' => $this->id
                        ];
                    default:
                        return [];
                }

            case $request->is('api/product-published'):
                switch ($request->method()) {
                    case 'GET':
                        return [
                            'id' => $this->id,
                            'name' => $this->name,
                            'ws_code' => $this->ws_code,
                            'category_id' => $this->category_id,
                            'is_live' => $this->is_live,
                            'created_at' => $this->created_at,
                        ];
                    case 'POST':
                        return [
                            'id' => $this->id,
                            'name' => $this->name,
                            'ws_code' => $this->ws_code
                        ];
                    default:
                        return [];
                }

            case $request->is('api/product-published/*'):
                switch ($request->method()) {
                    
                    case 'GET':
                        info($this->id);
                        return [
                            'id' => $this->id,
                            'product_draft_id' => $this->product_draft_id,
                            'name' => $this->name,
                            'ws_code' => $this->ws_code,
                            'category' => optional($this->category)->name,
                            'combination' => $this->combination,
                            'is_assured' => $this->is_assured,
                            'is_live' =>  $this->is_live,
                            'is_discontinued' =>  $this->is_discontinued,
                            'is_active' =>$this->is_active,
                            // 'created_by_id' => $this->created_by_id,
                            // 'updated_by_id' => $this->updated_by_id,
                            'created_at' => $this->created_at,
                            'images' => optional($this->draft->images)->map(function ($image) {
                                return [
                                    'id' => $image->id,
                                    'url' => $image->image_url,
                                ];
                            })
                        ];

                    case 'PUT':
                        return [
                            'id' => $this->id,
                            'name' => $this->name,
                            'ws_code' => $this->ws_code
                        ];
                    case 'DELETE':
                        return [
                            'id' => $this->id
                        ];
                    default:
                        return [];
                }

            default:
                return [];
        }
    }
}
