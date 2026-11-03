<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FacilityTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('master.create') || $this->user()->can('master.update');
    }

    public function rules(): array
    {
        $facilityId = $this->route('facility_type')?->id ?? $this->route('facility_type');

        return [
            'code'        => ['required', 'string', 'max:50', Rule::unique('facility_types', 'code')->ignore($facilityId)],
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode jenis fasilitas wajib diisi.',
            'code.unique'   => 'Kode jenis fasilitas sudah digunakan.',
            'name.required' => 'Nama jenis fasilitas wajib diisi.',
        ];
    }
}

