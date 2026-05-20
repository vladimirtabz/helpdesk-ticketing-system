<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Requester;
use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@helpdesk.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create Supervisor
        $supervisor = User::create([
            'name' => 'Sarah Supervisor',
            'email' => 'supervisor@helpdesk.com',
            'password' => Hash::make('password'),
            'role' => 'supervisor',
        ]);

        // Create Support Agents
        $agent1 = User::create([
            'name' => 'John Agent',
            'email' => 'john@helpdesk.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);

        $agent2 = User::create([
            'name' => 'Jane Agent',
            'email' => 'jane@helpdesk.com',
            'password' => Hash::make('password'),
            'role' => 'agent',
        ]);

        // Create Requester User
        $requesterUser = User::create([
            'name' => 'Mike Requester',
            'email' => 'mike@helpdesk.com',
            'password' => Hash::make('password'),
            'role' => 'requester',
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Technical Support', 'description' => 'Hardware and software technical issues', 'status' => 'active'],
            ['name' => 'Network Issues', 'description' => 'Network connectivity and infrastructure problems', 'status' => 'active'],
            ['name' => 'Account & Access', 'description' => 'Login, password, and access permission issues', 'status' => 'active'],
            ['name' => 'Software Installation', 'description' => 'Software installation and update requests', 'status' => 'active'],
            ['name' => 'General Inquiry', 'description' => 'General questions and information requests', 'status' => 'active'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Create Requesters
        $requesters = [
            ['first_name' => 'Alice', 'last_name' => 'Johnson', 'email' => 'alice@company.com', 'phone' => '09171234567', 'department' => 'Marketing'],
            ['first_name' => 'Bob', 'last_name' => 'Smith', 'email' => 'bob@company.com', 'phone' => '09181234567', 'department' => 'Engineering'],
            ['first_name' => 'Carol', 'last_name' => 'Williams', 'email' => 'carol@company.com', 'phone' => '09191234567', 'department' => 'HR'],
            ['first_name' => 'David', 'last_name' => 'Brown', 'email' => 'david@company.com', 'phone' => '09201234567', 'department' => 'Finance'],
            ['first_name' => 'Eva', 'last_name' => 'Davis', 'email' => 'eva@company.com', 'phone' => '09211234567', 'department' => 'Operations'],
        ];

        foreach ($requesters as $req) {
            Requester::create($req);
        }

        // Create Sample Tickets
        $tickets = [
            [
                'requester_id' => 1,
                'category_id' => 1,
                'subject' => 'Laptop not booting up',
                'description' => 'My work laptop is not turning on since this morning. I have tried holding the power button but nothing happens. The charging light is on.',
                'priority' => 'high',
                'status' => 'open',
                'assigned_user_id' => $agent1->id,
                'created_by' => $admin->id,
            ],
            [
                'requester_id' => 2,
                'category_id' => 2,
                'subject' => 'Cannot connect to VPN',
                'description' => 'I am unable to connect to the company VPN from my home network. Getting a timeout error after 30 seconds.',
                'priority' => 'medium',
                'status' => 'in_progress',
                'assigned_user_id' => $agent1->id,
                'created_by' => $admin->id,
            ],
            [
                'requester_id' => 3,
                'category_id' => 3,
                'subject' => 'Password reset request',
                'description' => 'I forgot my email password and need it reset. My username is cwilliams.',
                'priority' => 'low',
                'status' => 'resolved',
                'assigned_user_id' => $agent2->id,
                'created_by' => $admin->id,
            ],
            [
                'requester_id' => 4,
                'category_id' => 4,
                'subject' => 'Need Microsoft Office installed',
                'description' => 'I have a new computer and need Microsoft Office 365 installed. I have the license already.',
                'priority' => 'medium',
                'status' => 'pending',
                'assigned_user_id' => $agent2->id,
                'created_by' => $admin->id,
            ],
            [
                'requester_id' => 5,
                'category_id' => 5,
                'subject' => 'Printer not working on 3rd floor',
                'description' => 'The shared printer on the 3rd floor is showing as offline. Multiple users are affected.',
                'priority' => 'urgent',
                'status' => 'open',
                'assigned_user_id' => null,
                'created_by' => $supervisor->id,
            ],
            [
                'requester_id' => 1,
                'category_id' => 2,
                'subject' => 'Slow internet connection',
                'description' => 'My internet speed has been very slow for the past 2 days. Downloads are taking forever.',
                'priority' => 'medium',
                'status' => 'closed',
                'assigned_user_id' => $agent1->id,
                'created_by' => $admin->id,
            ],
        ];

        foreach ($tickets as $ticketData) {
            $ticket = Ticket::create($ticketData);

            // Add a sample reply to some tickets
            if ($ticket->status !== 'open') {
                TicketReply::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $ticket->assigned_user_id ?? $admin->id,
                    'message' => 'Thank you for reporting this issue. I am currently looking into it and will update you shortly.',
                    'reply_type' => 'reply',
                ]);
            }

            if ($ticket->status === 'resolved' || $ticket->status === 'closed') {
                TicketReply::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $ticket->assigned_user_id ?? $admin->id,
                    'message' => 'This issue has been resolved. Please let us know if you need further assistance.',
                    'reply_type' => 'reply',
                ]);
            }
        }
    }
}
