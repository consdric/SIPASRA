<?php

namespace App\Http\Requests\Tickets;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('ticket.create');
    }

    public function rules(): array
    {
        return [
            'building_id'      => ['required', 'exists:buildings,id'],
            'room_id'          => ['required', 'exists:rooms,id'],
            'facility_type_id' => ['required', 'exists:facility_types,id'],
            'description'      => ['required', 'string', 'min:10', 'max:5000'],
            'priority'         => ['nullable', 'in:Rendah,Sedang,Mendesak'],
            'attachments'      => ['nullable', 'array', 'max:5'],
            'attachments.*'    => ['file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'building_id.required'      => 'Gedung wajib dipilih.',
            'building_id.exists'        => 'Gedung tidak valid.',
            'room_id.required'          => 'Ruangan wajib dipilih.',
            'room_id.exists'            => 'Ruangan tidak valid.',
            'facility_type_id.required' => 'Jenis fasilitas wajib dipilih.',
            'facility_type_id.exists'   => 'Jenis fasilitas tidak valid.',
            'description.required'      => 'Deskripsi kendala wajib diisi.',
            'description.min'           => 'Deskripsi kendala minimal 10 karakter.',
            'attachments.*.mimes'       => 'Foto bukti kerusakan harus berformat JPG, JPEG, PNG, atau WEBP.',
            'attachments.*.max'         => 'Ukuran foto maksimal 5MB per file.',
        ];
    }
}

