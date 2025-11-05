<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'category' => 'required|string|max:255',
            'description' => 'required|string|min:10',
        ]);

        Report::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'status' => 'Pending',
        ]);

        // Handle AJAX requests
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => '✅ Your report has been submitted successfully! We\'ll review it within 24 hours.'
            ]);
        }

        // Handle traditional form submissions
        return redirect()->route('report.problem')
            ->with('success', '✅ Your report has been submitted successfully! We\'ll review it within 24 hours.');
    }

    public function index()
    {
        // Check if user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'This action is unauthorized.');
        }

        $query = Report::with('user');
        
        // Search functionality
        if (request('search')) {
            $search = request('search');
            $query->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('description', 'like', "%$search%");
        }
        
        // Filter by status
        if (request('status')) {
            $query->where('status', request('status'));
        }
        
        // Filter by category
        if (request('category')) {
            $query->where('category', request('category'));
        }
        
        // Sort by date
        $sortBy = request('sort_by', 'created_at');
        $direction = request('direction', 'desc');
        $query->orderBy($sortBy, $direction);

        $reports = $query->paginate(10);
        $categories = Report::select('category')->distinct()->pluck('category');

        return view('admin.reports.index', compact('reports', 'categories'));
    }

    public function show(Report $report)
    {
        // Check if user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'This action is unauthorized.');
        }
        
        // Check if JSON is requested
        if (request()->expectsJson()) {
            return response()->json([
                'id' => $report->id,
                'name' => $report->name,
                'email' => $report->email,
                'category' => $report->category,
                'description' => $report->description,
                'status' => $report->status,
                'created_at' => $report->created_at->format('M d, Y \a\t H:i'),
                'user' => $report->user ? [
                    'id' => $report->user->id,
                    'name' => $report->user->name,
                    'email' => $report->user->email
                ] : null
            ]);
        }
        
        return view('admin.reports.show', compact('report'));
    }

    public function updateStatus(Request $request, Report $report)
    {
        // Check if user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'This action is unauthorized.');
        }

        $validated = $request->validate([
            'status' => 'required|in:Pending,Reviewed,Resolved',
        ]);

        $report->update(['status' => $validated['status']]);
        
        if ($request->expectsJson()) {
            return response()->json(['success' => 'Status updated successfully!']);
        }
        
        return redirect()->back()->with('success', 'Report status updated!');
    }
    
    public function destroy(Request $request, Report $report)
    {
        // Check if user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'This action is unauthorized.');
        }
        
        $report->delete();
        
        // Handle AJAX requests
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Report deleted successfully!'
            ]);
        }
        
        return redirect()->back()->with('success', 'Report deleted successfully!');
    }
}
