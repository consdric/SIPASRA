<?php

namespace App\Http\Requests\Master;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('master.create') || $this->user()->can('master.update');
    }

    public function rules(): array
    {
        $roomId = $this->route('room')?->id ?? $this->route('room');
        $buildingId = $this->input('building_id');

        return [
            'building_id' => ['required', 'exists:buildings,id'],
            'code'        => [
                'required',
                'string',
                'max:50',
                Rule::unique('rooms', 'code')->where(fn ($query) => $query->where('building_id', $buildingId))->ignore($roomId),
            ],
            'name'        => ['required', 'string', 'max:255'],
            'floor'       => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'building_id.required' => 'Gedung wajib dipilih.',
            'code.required'        => 'Kode ruangan wajib diisi.',
            'code.unique'          => 'Kode ruangan sudah ada pada gedung yang sama.',
            'name.required'        => 'Nama ruangan wajib diisi.',
        ];
    }
}

