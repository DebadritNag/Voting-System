<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Election;
use App\Models\Vote;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::guard()->user();
        if ($user && $user->role === 'admin') {
            return $this->adminDashboard();
        }
        return $this->voterDashboard();
    }

    private function adminDashboard()
    {
        // Auto-update election statuses based on current time
        $this->updateElectionStatuses();
        
        $now = now();
        $totalVoters = User::where('role', 'voter')->count();
        $totalVotesCast = Vote::count();
        
        // Count active elections (between start and end dates)
        $activeElections = Election::where('start_date', '<=', $now)
            ->where('end_date', '>=', $now)
            ->count();
        
        // Count closed elections (after end date)
        $closedElections = Election::where('end_date', '<', $now)
            ->count();

        // Get participation data for each election
        $elections = Election::withCount('votes')
            ->with('candidates.votes')
            ->orderBy('created_at', 'desc')
            ->get();

        $topElections = Election::whereHas('votes')
            ->withCount('votes')
            ->orderBy('votes_count', 'desc')
            ->limit(3)
            ->get();

        $recentVotes = Vote::with('election', 'voter', 'candidate')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Calculate participation percentages
        $electionParticipation = [];
        foreach ($elections as $election) {
            $totalVoters = User::where('role', 'voter')->count();
            $votesCount = $election->votes_count;
            $percentage = $totalVoters > 0 ? round(($votesCount / $totalVoters) * 100, 2) : 0;
            $electionParticipation[$election->id] = [
                'election' => $election,
                'percentage' => $percentage,
                'voteCount' => $votesCount
            ];
        }

        return view('admin.dashboard', [
            'totalVoters' => $totalVoters,
            'totalVotesCast' => $totalVotesCast,
            'activeElections' => $activeElections,
            'closedElections' => $closedElections,
            'elections' => $elections,
            'topElections' => $topElections,
            'recentVotes' => $recentVotes,
            'electionParticipation' => $electionParticipation,
        ]);
    }

    private function voterDashboard()
    {
        // Auto-update election statuses based on current time
        $this->updateElectionStatuses();
        
        $user = Auth::guard()->user();
        $now = now();
        
        // Get upcoming elections (start_date is in the future)
        $upcomingElections = Election::where('start_date', '>', $now)
            ->with('candidates')
            ->withCount('votes')
            ->orderBy('start_date', 'asc')
            ->get();
        
        // Get active elections (current time is between start_date and end_date)
        $activeElections = Election::where('start_date', '<=', $now)
            ->where('end_date', '>=', $now)
            ->with('candidates')
            ->withCount('votes')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get closed elections (current time is after end_date)
        $closedElections = Election::where('end_date', '<', $now)
            ->with('candidates')
            ->withCount('votes')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get user's votes
        $userVotes = Vote::where('voter_id', $user->id)
            ->with('election', 'candidate')
            ->get()
            ->keyBy('election_id');

        return view('voter.dashboard', [
            'upcomingElections' => $upcomingElections,
            'activeElections' => $activeElections,
            'closedElections' => $closedElections,
            'userVotes' => $userVotes,
        ]);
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
