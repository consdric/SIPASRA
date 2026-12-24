<?php

namespace App\Http\Requests\Tickets;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;

class StoreWorkLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('worklog.create');
    }

    public function rules(): array
    {
        return [
            'notes'            => ['required', 'string', 'min:5', 'max:5000'],
            'status'           => ['nullable', 'in:' . implode(',', [
                Ticket::STATUS_PROCESSING,
                Ticket::STATUS_COMPLETED,
            ])],
            'before_photos'    => ['nullable', 'array', 'max:5'],
            'before_photos.*'  => ['file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'after_photos'     => ['nullable', 'array', 'max:5'],
            'after_photos.*'   => ['file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'notes.required'          => 'Catatan pengerjaan wajib diisi.',
            'notes.min'               => 'Catatan pengerjaan minimal 5 karakter.',
            'before_photos.*.mimes'   => 'Foto sebelum perbaikan harus berformat JPG, JPEG, PNG, atau WEBP.',
            'before_photos.*.max'     => 'Ukuran foto maksimal 5MB per file.',
            'after_photos.*.mimes'    => 'Foto sesudah perbaikan harus berformat JPG, JPEG, PNG, atau WEBP.',
            'after_photos.*.max'      => 'Ukuran foto maksimal 5MB per file.',
        ];
    }
}

