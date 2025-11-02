<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MoleculeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return match($this->route()->getName())
        {
            MOLECULE_CREATE => [
                'name' => 'required|string|max:255|unique:molecules,name',
                'is_active' => 'boolean',
            ],
            MOLECULE_UPDATE => [
                'name' => 'sometimes|string|max:255|unique:molecules,name,',
                'is_active' => 'sometimes|boolean',
            ],
            // MOLECULE_DELETE => [
            //     'id' => 'required|integer|exists:molecules,id,' . $this->route('molecule')->id,
            // ],
            // MOLECULE_SHOW => [
            //     'id' => 'required|integer|exists:molecules,id,' . $this->route('molecule')->id,
            // ],
            default => [],
        };
    }
}
