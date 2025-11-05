<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Vote;
use App\Models\Candidate;
use Illuminate\Http\Request;

class ResultsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $elections = Election::with('candidates', 'votes')->orderBy('created_at', 'desc')->get();
        
        return view('voter.check-results', compact('elections'));
    }

    public function electionResults($electionId)
    {
        try {
            $election = Election::with('candidates.votes')->findOrFail($electionId);
            
            // Get candidate vote counts
            $candidates = $election->candidates()->withCount('votes')->get();
            
            // Sort by votes descending
            $candidates = $candidates->sortByDesc('votes_count');
            
            $totalVotes = $election->votes()->count();
            
            // Get vote data for chart
            $voteData = $candidates->map(function ($candidate) use ($totalVotes) {
                $percentage = $totalVotes > 0 ? round(($candidate->votes_count / $totalVotes) * 100, 2) : 0;
                return [
                    'id' => $candidate->id,
                    'name' => $candidate->name,
                    'party' => $candidate->party ?? 'Independent',
                    'votes' => $candidate->votes_count ?? 0,
                    'percentage' => $percentage,
                ];
            });

            return response()->json([
                'status' => 'success',
                'election' => [
                    'id' => $election->id,
                    'title' => $election->title,
                    'description' => $election->description,
                    'status' => $election->getDisplayStatus(),
                ],
                'candidates' => $voteData->values()->all(), // Ensure array format
                'totalVotes' => $totalVotes,
                'winner' => $voteData->first(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unable to load election results: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function adminResults($electionId)
    {
        try {
            if (auth()->user()->role !== 'admin') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized access',
                ], 403);
            }

            $election = Election::with('candidates.votes')->findOrFail($electionId);
            
            // Get candidate vote counts
            $candidates = $election->candidates()->withCount('votes')->get();
            
            // Sort by votes descending
            $candidates = $candidates->sortByDesc('votes_count');
            
            $totalVotes = $election->votes()->count();
            
            // Get vote data for chart
            $voteData = $candidates->map(function ($candidate) use ($totalVotes) {
                $percentage = $totalVotes > 0 ? round(($candidate->votes_count / $totalVotes) * 100, 2) : 0;
                return [
                    'id' => $candidate->id,
                    'name' => $candidate->name,
                    'party' => $candidate->party ?? 'Independent',
                    'votes' => $candidate->votes_count ?? 0,
                    'percentage' => $percentage,
                ];
            });

            return response()->json([
                'status' => 'success',
                'election' => [
                    'id' => $election->id,
                    'title' => $election->title,
                    'description' => $election->description,
                    'status' => $election->getDisplayStatus(),
                    'start_date' => $election->start_date->format('Y-m-d H:i'),
                    'end_date' => $election->end_date->format('Y-m-d H:i'),
                ],
                'candidates' => $voteData->values()->all(), // Ensure array format
                'totalVotes' => $totalVotes,
                'winner' => $voteData->first(),
                'timestamp' => now()->format('Y-m-d H:i:s'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unable to load admin results: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function exportResults(Request $request, $electionId)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'This action is unauthorized.');
        }

        $format = $request->get('format', 'csv');
        $election = Election::with('candidates.votes')->findOrFail($electionId);
        
        $candidates = $election->candidates()->withCount('votes')->orderBy('votes_count', 'desc')->get();
        $totalVotes = $election->votes()->count();

        if ($format === 'csv') {
            return $this->exportCSV($election, $candidates, $totalVotes);
        } elseif ($format === 'pdf') {
            return $this->exportPDF($election, $candidates, $totalVotes);
        }

        return back()->with('error', 'Invalid export format');
    }

    private function exportCSV($election, $candidates, $totalVotes)
    {
        $filename = 'results_' . $election->id . '_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            "Content-type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
        ];

        $data = [
            ['Election Results: ' . $election->title],
            ['Exported: ' . now()->format('Y-m-d H:i:s')],
            [],
            ['Rank', 'Candidate', 'Party', 'Votes', 'Percentage'],
        ];

        $rank = 1;
        foreach ($candidates as $candidate) {
            $percentage = $totalVotes > 0 ? round(($candidate->votes_count / $totalVotes) * 100, 2) : 0;
            $data[] = [$rank++, $candidate->name, $candidate->party, $candidate->votes_count, $percentage . '%'];
        }

        $data[] = [];
        $data[] = ['Total Votes', $totalVotes];

        return response()->stream(function () use ($data) {
            $handle = fopen('php://output', 'w');
            foreach ($data as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, 200, $headers);
    }

    private function exportPDF($election, $candidates, $totalVotes)
    {
        $filename = 'results_' . $election->id . '_' . now()->format('Y-m-d_H-i-s') . '.txt';
        
        $content = "ELECTION RESULTS\n";
        $content .= "================\n\n";
        $content .= "Election: " . $election->title . "\n";
        $content .= "Status: " . $election->getDisplayStatus() . "\n";
        $content .= "Exported: " . now()->format('Y-m-d H:i:s') . "\n\n";
        
        $content .= "RESULTS\n";
        $content .= "-------\n";
        
        $rank = 1;
        foreach ($candidates as $candidate) {
            $percentage = $totalVotes > 0 ? round(($candidate->votes_count / $totalVotes) * 100, 2) : 0;
            $medalEmoji = match($rank) {
                1 => '🥇',
                2 => '🥈',
                3 => '🥉',
                default => ' ',
            };
            
            $content .= "\n" . $medalEmoji . " Rank " . $rank . "\n";
            $content .= "Name: " . $candidate->name . "\n";
            $content .= "Party: " . $candidate->party . "\n";
            $content .= "Votes: " . $candidate->votes_count . "\n";
            $content .= "Percentage: " . $percentage . "%\n";
            
            $rank++;
        }

        $content .= "\n\nTotal Votes Cast: " . $totalVotes . "\n";

        return response($content)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Content-Disposition', "attachment; filename=$filename");
    }
}
