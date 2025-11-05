<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vote;
use App\Models\Election;
use App\Models\Report;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role.admin']);
    }

    public function index()
    {
        // Check if user is admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'This action is unauthorized.');
        }

        // Calculate key metrics
        $totalVoters = User::where('role', 'voter')->count();
        $totalVotesCast = Vote::count();
        $totalElections = Election::count();
        $reportedProblems = Report::count();

        // Calculate turnout percentage
        $turnoutPercentage = ($totalVoters > 0 && $totalElections > 0)
            ? round(($totalVotesCast / ($totalVoters * $totalElections)) * 100, 2)
            : 0;

        // Voter turnout by election (last 7 elections)
        $turnoutData = Election::with('votes')
            ->orderBy('created_at', 'desc')
            ->limit(7)
            ->get()
            ->reverse()
            ->map(function ($election) use ($totalVoters) {
                $votes = $election->votes()->count();
                $percentage = $totalVoters > 0 ? round(($votes / $totalVoters) * 100, 2) : 0;
                return [
                    'name' => $election->title,
                    'votes' => $votes,
                    'percentage' => $percentage,
                ];
            });

        // Vote distribution by candidate (across all elections)
        $voteDistributionData = \DB::table('votes')
            ->join('candidates', 'votes.candidate_id', '=', 'candidates.id')
            ->select('candidates.name', \DB::raw('COUNT(votes.id) as votes'))
            ->groupBy('candidates.name')
            ->orderBy('votes', 'desc')
            ->limit(10)
            ->get()
            ->values();

        // Problem reports by category
        $problemData = Report::select('category', \DB::raw('COUNT(*) as count'))
            ->groupBy('category')
            ->orderBy('count', 'desc')
            ->get()
            ->values();

        // Problem status breakdown
        $problemStatus = Report::select('status', \DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->status => $item->count];
            });

        $lastUpdated = now();

        return view('admin.analytics', compact(
            'totalVoters',
            'totalVotesCast',
            'turnoutPercentage',
            'reportedProblems',
            'turnoutData',
            'voteDistributionData',
            'problemData',
            'problemStatus',
            'lastUpdated'
        ));
    }

    public function exportAnalytics(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'This action is unauthorized.');
        }

        $format = $request->get('format', 'csv');

        // Collect data
        $totalVoters = User::where('role', 'voter')->count();
        $totalVotesCast = Vote::count();
        $totalElections = Election::count();
        $reportedProblems = Report::count();
        $turnoutPercentage = ($totalVoters > 0 && $totalElections > 0)
            ? round(($totalVotesCast / ($totalVoters * $totalElections)) * 100, 2)
            : 0;

        if ($format === 'csv') {
            return $this->exportCSV($totalVoters, $totalVotesCast, $turnoutPercentage, $reportedProblems);
        } elseif ($format === 'pdf') {
            return $this->exportPDF($totalVoters, $totalVotesCast, $turnoutPercentage, $reportedProblems);
        }

        return back()->with('error', 'Invalid export format');
    }

    private function exportCSV($voters, $votes, $turnout, $problems)
    {
        $filename = 'analytics_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            "Content-type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $data = [
            ['Metric', 'Value'],
            ['Total Voters', $voters],
            ['Total Votes Cast', $votes],
            ['Turnout Percentage', $turnout . '%'],
            ['Reported Problems', $problems],
            ['Exported At', now()->format('Y-m-d H:i:s')],
        ];

        $handle = fopen('php://output', 'w');
        foreach ($data as $row) {
            fputcsv($handle, $row);
        }
        fclose($handle);

        return response()->stream(function () use ($handle, $data) {
            $handle = fopen('php://output', 'w');
            foreach ($data as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, 200, $headers);
    }

    private function exportPDF($voters, $votes, $turnout, $problems)
    {
        $filename = 'analytics_' . now()->format('Y-m-d_H-i-s') . '.pdf';
        $content = "Election Analytics Report\n";
        $content .= "=" . str_repeat("=", 50) . "\n\n";
        $content .= "Total Voters: " . $voters . "\n";
        $content .= "Total Votes Cast: " . $votes . "\n";
        $content .= "Turnout Percentage: " . $turnout . "%\n";
        $content .= "Reported Problems: " . $problems . "\n";
        $content .= "\nGenerated: " . now()->format('Y-m-d H:i:s') . "\n";

        return response($content)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Content-Disposition', "attachment; filename=$filename");
    }
}
