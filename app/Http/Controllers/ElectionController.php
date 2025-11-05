<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Candidate;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ElectionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role.admin')->except(['index', 'show']);
    }

    public function index()
    {
        // Auto-update election statuses
        $this->updateElectionStatuses();
        
        $elections = Election::with('candidates')
            ->withCount('votes')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('elections.index', compact('elections'));
    }

    public function create()
    {
        return view('elections.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:Upcoming,Active,Closed',
        ]);

        Election::create($validated);
        return redirect()->route('elections.index')->with('success', 'Election created successfully!');
    }

    public function show(Election $election)
    {
        // Auto-update election statuses
        $this->updateElectionStatuses();
        
        $election->load('candidates.votes');
        $election->loadCount('votes');
        
        // Check if current user has already voted
        $hasVoted = false;
        if (auth()->check()) {
            $hasVoted = $election->votes()->where('voter_id', auth()->id())->exists();
        }
        
        return view('elections.show', compact('election', 'hasVoted'));
    }

    public function edit(Election $election)
    {
        return view('elections.edit', compact('election'));
    }

    public function update(Request $request, Election $election)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:Upcoming,Active,Closed',
        ]);

        $election->update($validated);
        return redirect()->route('elections.index')->with('success', 'Election updated successfully!');
    }

    public function destroy(Election $election)
    {
        $election->delete();
        return redirect()->route('elections.index')->with('success', 'Election deleted successfully!');
    }

    public function addCandidate(Request $request, Election $election)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'party' => 'nullable|string|max:255',
            'photo' => 'nullable|image|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('candidates', 'public');
        }

        Candidate::create([
            'election_id' => $election->id,
            'name' => $validated['name'],
            'party' => $validated['party'],
            'photo' => $photoPath,
        ]);

        return redirect()->route('elections.show', $election)->with('success', 'Candidate added successfully!');
    }

    /**
     * Update all election statuses based on current time
     * Automatically transitions elections from Upcoming -> Active -> Closed
     */
    private function updateElectionStatuses()
    {
        $now = Carbon::now();

        // Update to Active: start_date <= now < end_date
        Election::where('start_date', '<=', $now)
            ->where('end_date', '>', $now)
            ->where('status', '!=', 'Active')
            ->update(['status' => 'Active']);

        // Update to Closed: now >= end_date
        Election::where('end_date', '<=', $now)
            ->where('status', '!=', 'Closed')
            ->update(['status' => 'Closed']);

        // Update to Upcoming: now < start_date
        Election::where('start_date', '>', $now)
            ->where('status', '!=', 'Upcoming')
            ->update(['status' => 'Upcoming']);
    }
}
