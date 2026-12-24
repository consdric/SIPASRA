<?php

namespace App\Http\Requests\Tickets;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTicketStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('ticket.update-status');
    }

    public function rules(): array
    {
        return [
            'status'          => ['required', 'in:' . implode(',', [
                Ticket::STATUS_PENDING,
                Ticket::STATUS_PROCESSING,
                Ticket::STATUS_COMPLETED,
                Ticket::STATUS_REJECTED,
            ])],
            'notes'           => ['nullable', 'string', 'max:1000'],
            'rejected_reason' => ['required_if:status,' . Ticket::STATUS_REJECTED, 'nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required'              => 'Status baru wajib dipilih.',
            'status.in'                    => 'Status yang dipilih tidak valid.',
            'rejected_reason.required_if' => 'Alasan penolakan wajib diisi jika tiket ditolak.',
        ];
    }
}

