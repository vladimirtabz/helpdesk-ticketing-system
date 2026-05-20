<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketReply;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Display the reports dashboard with optional date filtering.
     */
    public function index(Request $request)
    {
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        // Base query with optional date filter
        $ticketQuery = Ticket::query();
        if ($dateFrom) {
            $ticketQuery->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $ticketQuery->whereDate('created_at', '<=', $dateTo);
        }

        // Overall ticket statistics
        $totalTickets = (clone $ticketQuery)->count();
        $openTickets = (clone $ticketQuery)->where('status', 'open')->count();
        $inProgressTickets = (clone $ticketQuery)->where('status', 'in_progress')->count();
        $pendingTickets = (clone $ticketQuery)->where('status', 'pending')->count();
        $resolvedTickets = (clone $ticketQuery)->where('status', 'resolved')->count();
        $closedTickets = (clone $ticketQuery)->where('status', 'closed')->count();

        // Priority distribution
        $lowPriority = (clone $ticketQuery)->where('priority', 'low')->count();
        $mediumPriority = (clone $ticketQuery)->where('priority', 'medium')->count();
        $highPriority = (clone $ticketQuery)->where('priority', 'high')->count();
        $urgentPriority = (clone $ticketQuery)->where('priority', 'urgent')->count();

        // Category-based report
        $categoryReport = Category::withCount(['tickets' => function ($query) use ($dateFrom, $dateTo) {
                if ($dateFrom) {
                    $query->whereDate('created_at', '>=', $dateFrom);
                }
                if ($dateTo) {
                    $query->whereDate('created_at', '<=', $dateTo);
                }
            }])
            ->having('tickets_count', '>', 0)
            ->orderByDesc('tickets_count')
            ->get();

        // Agent performance report
        $agentReport = User::whereIn('role', ['agent', 'supervisor'])
            ->withCount([
                'assignedTickets' => function ($query) use ($dateFrom, $dateTo) {
                    if ($dateFrom) {
                        $query->whereDate('created_at', '>=', $dateFrom);
                    }
                    if ($dateTo) {
                        $query->whereDate('created_at', '<=', $dateTo);
                    }
                },
                'assignedTickets as resolved_tickets_count' => function ($query) use ($dateFrom, $dateTo) {
                    $query->where('status', 'resolved');
                    if ($dateFrom) {
                        $query->whereDate('created_at', '>=', $dateFrom);
                    }
                    if ($dateTo) {
                        $query->whereDate('created_at', '<=', $dateTo);
                    }
                },
                'assignedTickets as open_tickets_count' => function ($query) use ($dateFrom, $dateTo) {
                    $query->whereNotIn('status', ['resolved', 'closed']);
                    if ($dateFrom) {
                        $query->whereDate('created_at', '>=', $dateFrom);
                    }
                    if ($dateTo) {
                        $query->whereDate('created_at', '<=', $dateTo);
                    }
                },
            ])
            ->get();

        return view('reports.index', compact(
            'totalTickets',
            'openTickets',
            'inProgressTickets',
            'pendingTickets',
            'resolvedTickets',
            'closedTickets',
            'lowPriority',
            'mediumPriority',
            'highPriority',
            'urgentPriority',
            'categoryReport',
            'agentReport',
            'dateFrom',
            'dateTo'
        ));
    }

    /**
     * Export Ticket Summary as CSV.
     */
    public function exportSummary(Request $request): StreamedResponse
    {
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        $ticketQuery = Ticket::query();
        if ($dateFrom) {
            $ticketQuery->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $ticketQuery->whereDate('created_at', '<=', $dateTo);
        }

        $stats = [
            ['Status', 'Count'],
            ['Open', (clone $ticketQuery)->where('status', 'open')->count()],
            ['In Progress', (clone $ticketQuery)->where('status', 'in_progress')->count()],
            ['Pending', (clone $ticketQuery)->where('status', 'pending')->count()],
            ['Resolved', (clone $ticketQuery)->where('status', 'resolved')->count()],
            ['Closed', (clone $ticketQuery)->where('status', 'closed')->count()],
            ['Total', (clone $ticketQuery)->count()],
            [],
            ['Priority', 'Count'],
            ['Low', (clone $ticketQuery)->where('priority', 'low')->count()],
            ['Medium', (clone $ticketQuery)->where('priority', 'medium')->count()],
            ['High', (clone $ticketQuery)->where('priority', 'high')->count()],
            ['Urgent', (clone $ticketQuery)->where('priority', 'urgent')->count()],
        ];

        $filename = 'ticket_summary_' . now()->format('Y-m-d') . '.csv';

        return $this->streamCsv($filename, $stats);
    }

    /**
     * Export Category Report as CSV.
     */
    public function exportCategories(Request $request): StreamedResponse
    {
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        $categories = Category::withCount(['tickets' => function ($query) use ($dateFrom, $dateTo) {
                if ($dateFrom) {
                    $query->whereDate('created_at', '>=', $dateFrom);
                }
                if ($dateTo) {
                    $query->whereDate('created_at', '<=', $dateTo);
                }
            }])
            ->having('tickets_count', '>', 0)
            ->orderByDesc('tickets_count')
            ->get();

        $totalTickets = $categories->sum('tickets_count');

        $rows = [['Category', 'Tickets', 'Percentage']];
        foreach ($categories as $cat) {
            $pct = $totalTickets > 0 ? round(($cat->tickets_count / $totalTickets) * 100, 1) . '%' : '0%';
            $rows[] = [$cat->name, $cat->tickets_count, $pct];
        }

        $filename = 'category_report_' . now()->format('Y-m-d') . '.csv';

        return $this->streamCsv($filename, $rows);
    }

    /**
     * Export Agent Performance as CSV.
     */
    public function exportAgents(Request $request): StreamedResponse
    {
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        $agents = User::whereIn('role', ['agent', 'supervisor'])
            ->withCount([
                'assignedTickets' => function ($query) use ($dateFrom, $dateTo) {
                    if ($dateFrom) {
                        $query->whereDate('created_at', '>=', $dateFrom);
                    }
                    if ($dateTo) {
                        $query->whereDate('created_at', '<=', $dateTo);
                    }
                },
                'assignedTickets as resolved_tickets_count' => function ($query) use ($dateFrom, $dateTo) {
                    $query->where('status', 'resolved');
                    if ($dateFrom) {
                        $query->whereDate('created_at', '>=', $dateFrom);
                    }
                    if ($dateTo) {
                        $query->whereDate('created_at', '<=', $dateTo);
                    }
                },
                'assignedTickets as open_tickets_count' => function ($query) use ($dateFrom, $dateTo) {
                    $query->whereNotIn('status', ['resolved', 'closed']);
                    if ($dateFrom) {
                        $query->whereDate('created_at', '>=', $dateFrom);
                    }
                    if ($dateTo) {
                        $query->whereDate('created_at', '<=', $dateTo);
                    }
                },
            ])
            ->get();

        $rows = [['Agent', 'Role', 'Assigned', 'Resolved', 'Open', 'Resolution Rate']];
        foreach ($agents as $agent) {
            $rate = $agent->assigned_tickets_count > 0
                ? round(($agent->resolved_tickets_count / $agent->assigned_tickets_count) * 100, 1) . '%'
                : 'N/A';
            $rows[] = [
                $agent->name,
                ucfirst($agent->role),
                $agent->assigned_tickets_count,
                $agent->resolved_tickets_count,
                $agent->open_tickets_count,
                $rate,
            ];
        }

        $filename = 'agent_performance_' . now()->format('Y-m-d') . '.csv';

        return $this->streamCsv($filename, $rows);
    }

    /**
     * Export all tickets as CSV.
     */
    public function exportTickets(Request $request): StreamedResponse
    {
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        $query = Ticket::with(['requester', 'category', 'assignedUser', 'creator']);
        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $tickets = $query->orderByDesc('created_at')->get();

        $filename = 'all_tickets_' . now()->format('Y-m-d') . '.csv';

        return new StreamedResponse(function () use ($tickets) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Subject', 'Requester', 'Category', 'Priority', 'Status', 'Assigned To', 'Created By', 'Created At']);

            foreach ($tickets as $ticket) {
                fputcsv($handle, [
                    $ticket->id,
                    $ticket->subject,
                    $ticket->requester?->name ?? 'N/A',
                    $ticket->category?->name ?? 'N/A',
                    ucfirst($ticket->priority),
                    ucfirst(str_replace('_', ' ', $ticket->status)),
                    $ticket->assignedUser?->name ?? 'Unassigned',
                    $ticket->creator?->name ?? 'N/A',
                    $ticket->created_at->format('Y-m-d H:i'),
                ]);
            }

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Helper to stream CSV output.
     */
    private function streamCsv(string $filename, array $rows): StreamedResponse
    {
        return new StreamedResponse(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
