<?php

namespace App\Http\Requests\Tickets;

use Illuminate\Foundation\Http\FormRequest;

class VerifyTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('ticket.verify');
    }

    public function rules(): array
    {
        return [
            'priority' => ['required', 'in:Rendah,Sedang,Mendesak'],
            'notes'    => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'priority.required' => 'Prioritas penanganan wajib ditentukan.',
            'priority.in'       => 'Prioritas yang dipilih tidak valid.',
        ];
    }
}

