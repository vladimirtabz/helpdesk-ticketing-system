<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketReply extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'user_id',
        'message',
        'reply_type',
    ];

    /**
     * Get the ticket this reply belongs to.
     */
    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    /**
     * Get the user who made this reply.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get reply type label.
     */
    public function getReplyTypeLabelAttribute(): string
    {
        return match($this->reply_type) {
            'reply' => 'Reply',
            'internal_note' => 'Internal Note',
            'status_change' => 'Status Change',
            default => ucfirst($this->reply_type),
        };
    }
}
