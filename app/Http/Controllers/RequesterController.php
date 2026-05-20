<?php

namespace App\Http\Controllers;

use App\Models\Requester;
use Illuminate\Http\Request;

class RequesterController extends Controller
{
    /**
     * Display a listing of requesters.
     */
    public function index(Request $request)
    {
        $query = Requester::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%");
            });
        }

        $requesters = $query->latest()->paginate(10);
        return view('requesters.index', compact('requesters'));
    }

    /**
     * Show the form for creating a new requester.
     */
    public function create()
    {
        return view('requesters.create');
    }

    /**
     * Store a newly created requester.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:requesters,email',
            'phone' => 'required|string|max:20',
            'department' => 'nullable|string|max:255',
        ]);

        Requester::create($validated);

        return redirect()->route('requesters.index')->with('success', 'Requester created successfully.');
    }

    /**
     * Display the specified requester.
     */
    public function show(Requester $requester)
    {
        $requester->load('tickets.category', 'tickets.assignedUser');
        return view('requesters.show', compact('requester'));
    }

    /**
     * Show the form for editing the specified requester.
     */
    public function edit(Requester $requester)
    {
        return view('requesters.edit', compact('requester'));
    }

    /**
     * Update the specified requester.
     */
    public function update(Request $request, Requester $requester)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:requesters,email,' . $requester->id,
            'phone' => 'required|string|max:20',
            'department' => 'nullable|string|max:255',
        ]);

        $requester->update($validated);

        return redirect()->route('requesters.index')->with('success', 'Requester updated successfully.');
    }

    /**
     * Remove the specified requester.
     */
    public function destroy(Requester $requester)
    {
        $requester->delete();
        return redirect()->route('requesters.index')->with('success', 'Requester deleted successfully.');
    }
}
