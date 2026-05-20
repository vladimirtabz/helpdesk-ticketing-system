<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketReply;
use App\Models\Requester;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Display a listing of tickets.
     */
    public function index(Request $request)
    {
        $query = Ticket::with(['requester', 'category', 'assignedUser', 'creator']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('id', $search);
            });
        }

        // Role-based filtering
        $user = auth()->user();
        if ($user->role === 'agent') {
            $query->where('assigned_user_id', $user->id);
        }

        $tickets = $query->latest()->paginate(10);
        $categories = Category::where('status', 'active')->get();

        return view('tickets.index', compact('tickets', 'categories'));
    }

    /**
     * Show the form for creating a new ticket.
     */
    public function create()
    {
        $requesters = Requester::orderBy('first_name')->get();
        $categories = Category::where('status', 'active')->orderBy('name')->get();
        $agents = User::whereIn('role', ['agent', 'supervisor'])->orderBy('name')->get();

        return view('tickets.create', compact('requesters', 'categories', 'agents'));
    }

    /**
     * Store a newly created ticket.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'requester_id' => 'required|exists:requesters,id',
            'category_id' => 'required|exists:categories,id',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:open,in_progress,pending,resolved,closed',
            'assigned_user_id' => 'nullable|exists:users,id',
        ]);

        $validated['created_by'] = auth()->id();

        $ticket = Ticket::create($validated);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket created successfully.');
    }

    /**
     * Display the specified ticket.
     */
    public function show(Ticket $ticket)
    {
        // Agents may only view tickets assigned to them
        $user = auth()->user();
        if ($user->role === 'agent' && $ticket->assigned_user_id !== $user->id) {
            abort(403, 'You are not authorized to view this ticket.');
        }

        $ticket->load(['requester', 'category', 'assignedUser', 'creator', 'replies.user']);
        $agents = User::whereIn('role', ['agent', 'supervisor'])->orderBy('name')->get();

        return view('tickets.show', compact('ticket', 'agents'));
    }

    /**
     * Show the form for editing the specified ticket.
     */
    public function edit(Ticket $ticket)
    {
        // Agents may only edit tickets assigned to them
        $user = auth()->user();
        if ($user->role === 'agent' && $ticket->assigned_user_id !== $user->id) {
            abort(403, 'You are not authorized to edit this ticket.');
        }

        // Closed tickets cannot be edited
        if ($ticket->status === 'closed') {
            return redirect()->route('tickets.show', $ticket)
                ->with('error', 'Closed tickets cannot be edited.');
        }

        $requesters = Requester::orderBy('first_name')->get();
        $categories = Category::where('status', 'active')->orderBy('name')->get();
        $agents = User::whereIn('role', ['agent', 'supervisor'])->orderBy('name')->get();

        return view('tickets.edit', compact('ticket', 'requesters', 'categories', 'agents'));
    }

    /**
     * Update the specified ticket.
     */
    public function update(Request $request, Ticket $ticket)
    {
        // Agents may only update tickets assigned to them
        $user = auth()->user();
        if ($user->role === 'agent' && $ticket->assigned_user_id !== $user->id) {
            abort(403, 'You are not authorized to update this ticket.');
        }

        if ($ticket->status === 'closed') {
            return redirect()->route('tickets.show', $ticket)
                ->with('error', 'Closed tickets cannot be edited.');
        }

        $validated = $request->validate([
            'requester_id'     => 'required|exists:requesters,id',
            'category_id'      => 'required|exists:categories,id',
            'subject'          => 'required|string|max:255',
            'description'      => 'required|string',
            'priority'         => 'required|in:low,medium,high,urgent',
            'status'           => 'required|in:open,in_progress,pending,resolved,closed',
            'assigned_user_id' => 'nullable|exists:users,id',
        ]);

        // Enforce forward-only status transition
        if (!$ticket->canTransitionTo($validated['status'])) {
            return back()->withErrors([
                'status' => 'Invalid status transition. Ticket status can only move forward (current: ' . $ticket->status_label . ').',
            ])->withInput();
        }

        $ticket->update($validated);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket updated successfully.');
    }

    /**
     * Update ticket status.
     */
    public function updateStatus(Request $request, Ticket $ticket)
    {
        // Agents may only update status on tickets assigned to them
        $user = auth()->user();
        if ($user->role === 'agent' && $ticket->assigned_user_id !== $user->id) {
            abort(403, 'You are not authorized to update this ticket.');
        }

        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,pending,resolved,closed',
        ]);

        // Enforce forward-only status transition
        if (!$ticket->canTransitionTo($validated['status'])) {
            return back()->with('error',
                'Invalid status transition. Ticket status can only move forward (current: ' . $ticket->status_label . ').');
        }

        $oldStatus = $ticket->status_label;
        $ticket->update($validated);

        // Log the status change
        TicketReply::create([
            'ticket_id'  => $ticket->id,
            'user_id'    => auth()->id(),
            'message'    => "Status changed from {$oldStatus} to {$ticket->status_label}",
            'reply_type' => 'status_change',
        ]);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket status updated successfully.');
    }

    /**
     * Assign ticket to an agent.
     */
    public function assign(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'assigned_user_id' => 'required|exists:users,id',
        ]);

        $ticket->update($validated);

        // Log the assignment
        $agent = User::find($validated['assigned_user_id']);
        TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => "Ticket assigned to {$agent->name}",
            'reply_type' => 'status_change',
        ]);

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket assigned successfully.');
    }

    /**
     * Remove the specified ticket.
     */
    public function destroy(Ticket $ticket)
    {
        // Only admins can delete tickets
        if (auth()->user()->role !== 'admin') {
            abort(403, 'You are not authorized to delete tickets.');
        }

        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Ticket deleted successfully.');
    }
}
