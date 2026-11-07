<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING    = 'Menunggu Verifikasi';
    public const STATUS_PROCESSING = 'Sedang Ditangani';
    public const STATUS_COMPLETED  = 'Selesai';
    public const STATUS_REJECTED   = 'Ditolak';

    public const PRIORITY_LOW    = 'Rendah';
    public const PRIORITY_MEDIUM = 'Sedang';
    public const PRIORITY_URGENT = 'Mendesak';

    protected $fillable = [
        'ticket_number',
        'user_id',
        'building_id',
        'room_id',
        'facility_type_id',
        'description',
        'priority',
        'status',
        'reported_at',
        'resolved_at',
        'rejected_reason',
    ];

    protected $casts = [
        'reported_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function facilityType(): BelongsTo
    {
        return $this->belongsTo(FacilityType::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(TicketAttachment::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(TicketAssignment::class)->latest('assigned_at');
    }

    public function latestAssignment(): HasOne
    {
        return $this->hasOne(TicketAssignment::class)->latestOfMany('assigned_at');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(TicketStatusHistory::class)->latest();
    }

    public function workLogs(): HasMany
    {
        return $this->hasMany(WorkLog::class)->latest();
    }

    /**
     * Scope query to only tickets accessible by the given user.
     */
    public function scopeAccessibleBy(Builder $query, User $user): Builder
    {
        if ($user->can('ticket.view-all')) {
            return $query;
        }

        if ($user->hasRole('Teknisi')) {
            return $query->whereHas('assignments', function (Builder $q) use ($user) {
                $q->where('technician_id', $user->id);
            });
        }

        return $query->where('user_id', $user->id);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING    => 'badge-light-warning',
            self::STATUS_PROCESSING => 'badge-light-primary',
            self::STATUS_COMPLETED  => 'badge-light-success',
            self::STATUS_REJECTED   => 'badge-light-danger',
            default                 => 'badge-light-secondary',
        };
    }

    public function getPriorityBadgeClassAttribute(): string
    {
        return match ($this->priority) {
            self::PRIORITY_LOW    => 'badge-light-info',
            self::PRIORITY_MEDIUM => 'badge-light-warning',
            self::PRIORITY_URGENT => 'badge-light-danger',
            default               => 'badge-light-secondary',
        };
    }
}

