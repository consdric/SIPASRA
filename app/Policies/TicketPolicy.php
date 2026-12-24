<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TicketPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('ticket.view')
            || $user->can('ticket.view-all')
            || $user->can('ticket.view-own');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Ticket $ticket): bool
    {
        if ($user->can('ticket.view-all')) {
            return true;
        }

        if ($user->hasRole('Teknisi')) {
            return $ticket->assignments()->where('technician_id', $user->id)->exists();
        }

        return $ticket->user_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('ticket.create');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Ticket $ticket): bool
    {
        if ($user->can('ticket.update')) {
            return true;
        }

        // Mahasiswa may only update their own ticket while it is still pending verification
        if ($ticket->user_id === $user->id && $ticket->status === Ticket::STATUS_PENDING) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Ticket $ticket): bool
    {
        return $user->can('ticket.delete');
    }

    /**
     * Determine whether the user can verify the ticket and set priority.
     */
    public function verify(User $user, Ticket $ticket): bool
    {
        return $user->can('ticket.verify');
    }

    /**
     * Determine whether the user can assign technicians to the ticket.
     */
    public function assign(User $user, Ticket $ticket): bool
    {
        return $user->can('ticket.assign');
    }

    /**
     * Determine whether the user can update the ticket status.
     */
    public function updateStatus(User $user, Ticket $ticket): bool
    {
        if (! $user->can('ticket.update-status')) {
            return false;
        }

        if ($user->hasRole('Teknisi')) {
            return $ticket->assignments()->where('technician_id', $user->id)->exists();
        }

        return true;
    }
}

