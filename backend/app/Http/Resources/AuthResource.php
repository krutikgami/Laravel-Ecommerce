<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return match ($request->route()->getName()) {
            AUTH_LOGIN =>  [
                'id' => $this->user->id ?? null,
                'name' => $this->user->name ?? null,
                'email' => $this->user->email ?? null,
                'token' => $this->when(isset($this->access_token), $this->access_token),
                'token_type' => $this->when(isset($this->token_type), $this->token_type),
            ],
            AUTH_REGISTER => [
                'id' => $this->id,
                'name' => $this->name,
                'email' => $this->email,
            ],
            default => [],
        };
    }
}