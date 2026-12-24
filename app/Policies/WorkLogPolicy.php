<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;
use App\Models\WorkLog;
use Illuminate\Auth\Access\HandlesAuthorization;

class WorkLogPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('worklog.view');
    }

    public function view(User $user, WorkLog $workLog): bool
    {
        return $user->can('worklog.view');
    }

    public function create(User $user, Ticket $ticket): bool
    {
        if (! $user->can('worklog.create')) {
            return false;
        }

        if ($user->can('ticket.view-all')) {
            return true;
        }

        return $ticket->assignments()->where('technician_id', $user->id)->exists();
    }

    public function update(User $user, WorkLog $workLog): bool
    {
        if (! $user->can('worklog.update')) {
            return false;
        }

        return $workLog->technician_id === $user->id;
    }
}

