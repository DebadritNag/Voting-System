<?php

namespace App\Http\Controllers;

use App\Models\Vote;
use App\Models\Election;
use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VoteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role.voter');
    }

    public function vote(Request $request)
    {
        try {
            $validated = $request->validate([
                'election_id' => 'required|exists:elections,id',
                'candidate_id' => 'required|exists:candidates,id',
            ]);

            $election = Election::findOrFail($validated['election_id']);
            $candidate = Candidate::findOrFail($validated['candidate_id']);
            $voter = Auth::guard()->user();

            // Check if election is active (based on status and dates)
            if (!$election->isActive()) {
                return response()->json(['error' => 'This election is not active or has ended'], 403);
            }

            // Check if candidate belongs to election
            if ($candidate->election_id !== $election->id) {
                return response()->json(['error' => 'Invalid candidate for this election'], 403);
            }

            // Check if user already voted
            $existingVote = Vote::where('election_id', $election->id)
                ->where('voter_id', $voter->id)
                ->first();

            if ($existingVote) {
                return response()->json(['error' => 'You have already voted in this election'], 403);
            }

            // Create the vote
            Vote::create([
                'election_id' => $election->id,
                'candidate_id' => $candidate->id,
                'voter_id' => $voter->id,
            ]);

            return response()->json(['success' => 'Vote recorded successfully!']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getResults(Request $request)
    {
        $validated = $request->validate([
            'election_id' => 'required|exists:elections,id',
        ]);

        $election = Election::with('candidates.votes')
            ->findOrFail($validated['election_id']);

        $candidates = $election->candidates->map(function ($candidate) {
            return [
                'id' => $candidate->id,
                'name' => $candidate->name,
                'party' => $candidate->party,
                'photo' => $candidate->photo,
                'votes' => $candidate->votes->count(),
            ];
        });

        return response()->json([
            'election' => $election,
            'candidates' => $candidates,
            'totalVotes' => $election->votes->count(),
        ]);
    }
}
