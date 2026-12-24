<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\TicketAssignment;
use App\Models\TicketAttachment;
use App\Models\TicketStatusHistory;
use App\Models\User;
use App\Models\WorkLog;
use App\Models\WorkLogAttachment;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketService
{
    /**
     * Generate unique ticket number: SIPASRA-YYYY-XXXXXX
     */
    public function generateTicketNumber(): string
    {
        $year = date('Y');
        $prefix = "SIPASRA-{$year}-";

        $latest = Ticket::withTrashed()
            ->where('ticket_number', 'like', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->value('ticket_number');

        if ($latest) {
            $parts = explode('-', $latest);
            $lastNumber = isset($parts[2]) ? (int) $parts[2] : 0;
            $nextNumber = str_pad((string) ($lastNumber + 1), 6, '0', STR_PAD_LEFT);
        } else {
            $nextNumber = '000001';
        }

        return $prefix . $nextNumber;
    }

    /**
     * Create a new ticket with attachments and initial status history.
     */
    public function createTicket(array $data, User $user, array $attachments = []): Ticket
    {
        return DB::transaction(function () use ($data, $user, $attachments) {
            $ticketNumber = $this->generateTicketNumber();

            $ticket = Ticket::create([
                'ticket_number'    => $ticketNumber,
                'user_id'          => $user->id,
                'building_id'      => $data['building_id'],
                'room_id'          => $data['room_id'],
                'facility_type_id' => $data['facility_type_id'],
                'description'      => $data['description'],
                'priority'         => $data['priority'] ?? Ticket::PRIORITY_MEDIUM,
                'status'           => Ticket::STATUS_PENDING,
                'reported_at'      => Carbon::now(),
            ]);

            // Save initial status history
            TicketStatusHistory::create([
                'ticket_id'  => $ticket->id,
                'user_id'    => $user->id,
                'old_status' => null,
                'new_status' => Ticket::STATUS_PENDING,
                'notes'      => 'Pengaduan berhasil dibuat oleh ' . $user->name,
            ]);

            // Save uploaded photos safely
            foreach ($attachments as $file) {
                if ($file instanceof UploadedFile && $file->isValid()) {
                    $this->storeAttachment($ticket, $file);
                }
            }

            return $ticket;
        });
    }

    /**
     * Store ticket attachment file in public storage disk.
     */
    public function storeAttachment(Ticket $ticket, UploadedFile $file): TicketAttachment
    {
        $originalName = $file->getClientOriginalName();
        $safeExtension = strtolower($file->getClientOriginalExtension());
        $hashedName = Str::random(32) . '.' . $safeExtension;
        $path = $file->storeAs('attachments/tickets/' . date('Y/m'), $hashedName, 'public');

        return TicketAttachment::create([
            'ticket_id' => $ticket->id,
            'file_path' => $path,
            'file_name' => $originalName,
            'file_size' => $file->getSize() ?: 0,
            'mime_type' => $file->getMimeType(),
        ]);
    }

    /**
     * Verify ticket and set priority.
     */
    public function verifyTicket(Ticket $ticket, array $data, User $actor): Ticket
    {
        return DB::transaction(function () use ($ticket, $data, $actor) {
            $oldPriority = $ticket->priority;
            $newPriority = $data['priority'] ?? $ticket->priority;

            $ticket->update([
                'priority' => $newPriority,
            ]);

            TicketStatusHistory::create([
                'ticket_id'  => $ticket->id,
                'user_id'    => $actor->id,
                'old_status' => $ticket->status,
                'new_status' => $ticket->status,
                'notes'      => 'Tiket diverifikasi oleh ' . $actor->name . '. Prioritas diset ke: ' . $newPriority . (! empty($data['notes']) ? " ({$data['notes']})" : ''),
            ]);

            return $ticket;
        });
    }

    /**
     * Assign a technician to the ticket.
     */
    public function assignTechnician(Ticket $ticket, int $technicianId, User $assigner, ?string $notes = null): TicketAssignment
    {
        return DB::transaction(function () use ($ticket, $technicianId, $assigner, $notes) {
            $technician = User::findOrFail($technicianId);

            $assignment = TicketAssignment::create([
                'ticket_id'     => $ticket->id,
                'technician_id' => $technician->id,
                'assigned_by'   => $assigner->id,
                'notes'         => $notes,
                'assigned_at'   => Carbon::now(),
            ]);

            // Transition status to 'Sedang Ditangani' if it was pending
            $oldStatus = $ticket->status;
            if ($ticket->status === Ticket::STATUS_PENDING) {
                $ticket->update(['status' => Ticket::STATUS_PROCESSING]);

                TicketStatusHistory::create([
                    'ticket_id'  => $ticket->id,
                    'user_id'    => $assigner->id,
                    'old_status' => $oldStatus,
                    'new_status' => Ticket::STATUS_PROCESSING,
                    'notes'      => 'Tiket ditugaskan kepada ' . $technician->name . ($notes ? ". Catatan: {$notes}" : ''),
                ]);
            } else {
                TicketStatusHistory::create([
                    'ticket_id'  => $ticket->id,
                    'user_id'    => $assigner->id,
                    'old_status' => $oldStatus,
                    'new_status' => $oldStatus,
                    'notes'      => 'Penugasan teknisi diperbarui: ditugaskan kepada ' . $technician->name . ($notes ? ". Catatan: {$notes}" : ''),
                ]);
            }

            return $assignment;
        });
    }

    /**
     * Update ticket status and record history.
     */
    public function updateStatus(Ticket $ticket, string $newStatus, User $actor, ?string $notes = null, ?string $rejectedReason = null): Ticket
    {
        return DB::transaction(function () use ($ticket, $newStatus, $actor, $notes, $rejectedReason) {
            $oldStatus = $ticket->status;

            $updates = ['status' => $newStatus];

            if ($newStatus === Ticket::STATUS_COMPLETED) {
                $updates['resolved_at'] = Carbon::now();
            }

            if ($newStatus === Ticket::STATUS_REJECTED && $rejectedReason) {
                $updates['rejected_reason'] = $rejectedReason;
            }

            $ticket->update($updates);

            $historyNotes = $notes;
            if ($newStatus === Ticket::STATUS_REJECTED && $rejectedReason) {
                $historyNotes = ($historyNotes ? $historyNotes . '. ' : '') . 'Alasan penolakan: ' . $rejectedReason;
            }

            TicketStatusHistory::create([
                'ticket_id'  => $ticket->id,
                'user_id'    => $actor->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'notes'      => $historyNotes ?: 'Status diperbarui menjadi ' . $newStatus . ' oleh ' . $actor->name,
            ]);

            return $ticket;
        });
    }

    /**
     * Add work log for a technician.
     */
    public function addWorkLog(Ticket $ticket, User $technician, string $notes, ?string $newStatus = null, array $beforePhotos = [], array $afterPhotos = []): WorkLog
    {
        return DB::transaction(function () use ($ticket, $technician, $notes, $newStatus, $beforePhotos, $afterPhotos) {
            $workLog = WorkLog::create([
                'ticket_id'     => $ticket->id,
                'technician_id' => $technician->id,
                'notes'         => $notes,
                'status'        => $newStatus ?: $ticket->status,
            ]);

            // Save before photos
            foreach ($beforePhotos as $file) {
                if ($file instanceof UploadedFile && $file->isValid()) {
                    $safeExtension = strtolower($file->getClientOriginalExtension());
                    $path = $file->storeAs('attachments/work-logs/' . date('Y/m'), Str::random(32) . '.' . $safeExtension, 'public');
                    WorkLogAttachment::create([
                        'work_log_id' => $workLog->id,
                        'file_path'   => $path,
                        'file_name'   => $file->getClientOriginalName(),
                        'file_type'   => 'before',
                    ]);
                }
            }

            // Save after photos
            foreach ($afterPhotos as $file) {
                if ($file instanceof UploadedFile && $file->isValid()) {
                    $safeExtension = strtolower($file->getClientOriginalExtension());
                    $path = $file->storeAs('attachments/work-logs/' . date('Y/m'), Str::random(32) . '.' . $safeExtension, 'public');
                    WorkLogAttachment::create([
                        'work_log_id' => $workLog->id,
                        'file_path'   => $path,
                        'file_name'   => $file->getClientOriginalName(),
                        'file_type'   => 'after',
                    ]);
                }
            }

            // If technician updated status
            if ($newStatus && $newStatus !== $ticket->status) {
                $this->updateStatus($ticket, $newStatus, $technician, 'Update status melalui log pengerjaan: ' . $notes);
            }

            return $workLog;
        });
    }
}

