<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    /**
     * Defines the allowed forward-only status order.
     * A ticket may only move to a status that comes after its current one.
     */
    const STATUS_ORDER = [
        'open'        => 0,
        'in_progress' => 1,
        'pending'     => 2,
        'resolved'    => 3,
        'closed'      => 4,
    ];

    /**
     * Returns the list of statuses this ticket is allowed to transition to.
     * Includes the current status (for display) plus all forward statuses.
     */
    public function allowedNextStatuses(): array
    {
        $currentOrder = self::STATUS_ORDER[$this->status] ?? 0;

        return array_filter(
            self::STATUS_ORDER,
            fn($order) => $order >= $currentOrder,
            ARRAY_FILTER_USE_BOTH
        );
    }

    /**
     * Determines whether a transition to the given status is valid.
     * Only allows strictly forward movement (same status is allowed to
     * support updates that don't change the status).
     */
    public function canTransitionTo(string $newStatus): bool
    {
        $currentOrder = self::STATUS_ORDER[$this->status] ?? 0;
        $newOrder     = self::STATUS_ORDER[$newStatus]     ?? -1;

        return $newOrder >= $currentOrder;
    }

    /**
     * Checks whether this ticket is in a terminal state (resolved or closed).
     */
    public function isTerminal(): bool
    {
        return in_array($this->status, ['resolved', 'closed']);
    }

    protected $fillable = [
        'requester_id',
        'category_id',
        'subject',
        'description',
        'priority',
        'status',
        'assigned_user_id',
        'created_by',
    ];

    /**
     * Get the requester who owns this ticket.
     */
    public function requester()
    {
        return $this->belongsTo(Requester::class);
    }

    /**
     * Get the category of this ticket.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the agent assigned to this ticket.
     */
    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    /**
     * Get the user who created this ticket.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get replies for this ticket.
     */
    public function replies()
    {
        return $this->hasMany(TicketReply::class);
    }

    /**
     * Get priority badge color.
     */
    public function getPriorityColorAttribute(): string
    {
        return match($this->priority) {
            'low' => 'success',
            'medium' => 'info',
            'high' => 'warning',
            'urgent' => 'danger',
            default => 'secondary',
        };
    }

    /**
     * Get status badge color.
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'open' => 'primary',
            'in_progress' => 'info',
            'pending' => 'warning',
            'resolved' => 'success',
            'closed' => 'secondary',
            default => 'secondary',
        };
    }

    /**
     * Get formatted status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'open' => 'Open',
            'in_progress' => 'In Progress',
            'pending' => 'Pending',
            'resolved' => 'Resolved',
            'closed' => 'Closed',
            default => ucfirst($this->status),
        };
    }
}
