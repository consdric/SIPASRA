<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BuildingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('master.create') || $this->user()->can('master.update');
    }

    public function rules(): array
    {
        $buildingId = $this->route('building')?->id ?? $this->route('building');

        return [
            'code'        => ['required', 'string', 'max:50', Rule::unique('buildings', 'code')->ignore($buildingId)],
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode gedung wajib diisi.',
            'code.unique'   => 'Kode gedung sudah digunakan.',
            'name.required' => 'Nama gedung wajib diisi.',
        ];
    }
}

