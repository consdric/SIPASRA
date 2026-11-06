<?php

namespace App\Http\Requests\Tickets;

use Illuminate\Foundation\Http\FormRequest;

class AssignTechnicianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('ticket.assign');
    }

    public function rules(): array
    {
        return [
            'technician_id' => ['required', 'exists:users,id'],
            'notes'         => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'technician_id.required' => 'Teknisi wajib dipilih.',
            'technician_id.exists'   => 'Teknisi yang dipilih tidak valid.',
        ];
    }
}

