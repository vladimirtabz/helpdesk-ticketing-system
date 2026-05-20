<?php

namespace App\Http\Controllers;

use App\Models\TicketReply;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketReplyController extends Controller
{
    /**
     * Store a newly created ticket reply.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'message' => 'required|string',
            'reply_type' => 'required|in:reply,internal_note',
        ]);

        $ticket = Ticket::findOrFail($validated['ticket_id']);

        // Closed tickets cannot receive replies unless reopened
        if ($ticket->status === 'closed') {
            return redirect()->route('tickets.show', $ticket)
                ->with('error', 'Cannot reply to a closed ticket. Please reopen it first.');
        }

        $validated['user_id'] = auth()->id();

        TicketReply::create($validated);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Reply added successfully.');
    }
}
