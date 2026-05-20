<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketReply;
use App\Models\Requester;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $user = auth()->user();

        // Agents see only their assigned tickets; admins/supervisors see all
        $baseQuery = Ticket::query();
        if ($user->role === 'agent') {
            $baseQuery->where('assigned_user_id', $user->id);
        }

        $totalTickets = (clone $baseQuery)->count();
        $openTickets = (clone $baseQuery)->where('status', 'open')->count();
        $inProgressTickets = (clone $baseQuery)->where('status', 'in_progress')->count();
        $pendingTickets = (clone $baseQuery)->where('status', 'pending')->count();
        $resolvedTickets = (clone $baseQuery)->where('status', 'resolved')->count();
        $closedTickets = (clone $baseQuery)->where('status', 'closed')->count();

        $highPriorityTickets = (clone $baseQuery)->whereIn('priority', ['high', 'urgent'])
            ->whereNotIn('status', ['resolved', 'closed'])
            ->count();

        $recentTickets = (clone $baseQuery)->with(['requester', 'category', 'assignedUser'])
            ->latest()
            ->take(10)
            ->get();

        $replyQuery = TicketReply::with(['ticket', 'user']);
        if ($user->role === 'agent') {
            $replyQuery->whereHas('ticket', function ($query) use ($user) {
                $query->where('assigned_user_id', $user->id);
            });
        }
        
        $recentReplies = $replyQuery->latest()->take(5)->get();

        // Agent-specific data
        $myTickets = 0;
        if ($user->role === 'agent' || $user->role === 'supervisor') {
            $myTickets = Ticket::where('assigned_user_id', $user->id)
                ->whereNotIn('status', ['resolved', 'closed'])
                ->count();
        }

        $totalRequesters = Requester::count();
        $totalCategories = Category::where('status', 'active')->count();

        return view('dashboard', compact(
            'totalTickets',
            'openTickets',
            'inProgressTickets',
            'pendingTickets',
            'resolvedTickets',
            'closedTickets',
            'highPriorityTickets',
            'recentTickets',
            'recentReplies',
            'myTickets',
            'totalRequesters',
            'totalCategories'
        ));
    }
}
