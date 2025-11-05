<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\ElectionController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\ResultsController;
use App\Http\Controllers\FeatureController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Feature detail pages
Route::get('/features/{feature}', [FeatureController::class, 'show'])->name('features.show');

// Language toggle route
Route::get('/locale/{locale}', [LanguageController::class, 'switchLang'])->name('locale.set');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verify.email.if.required'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Elections routes
Route::middleware('auth')->group(function () {
    Route::resource('elections', ElectionController::class);
    Route::post('elections/{election}/candidates', [ElectionController::class, 'addCandidate'])->name('elections.addCandidate');
});

// Candidates routes (Admin only)
Route::middleware(['auth', 'role.admin'])->group(function () {
    Route::resource('candidates', CandidateController::class);
});

// Vote routes
Route::middleware(['auth', 'role.voter'])->group(function () {
    Route::post('/vote', [VoteController::class, 'vote'])->name('vote.cast');
    Route::get('/vote/results', [VoteController::class, 'getResults'])->name('vote.results');
});

// Results routes
Route::middleware('auth')->group(function () {
    Route::get('/check-results', [ResultsController::class, 'index'])->name('results.index');
    Route::get('/api/results/{election}', [ResultsController::class, 'electionResults'])->name('results.election');
    Route::get('/vote-history', function () {
        return view('voter.vote-history');
    })->name('vote.history');
});

// Analytics routes
Route::middleware(['auth', 'role.admin'])->group(function () {
    Route::get('/admin/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::post('/admin/analytics/export', [AnalyticsController::class, 'exportAnalytics'])->name('analytics.export');
    Route::get('/admin/results', function () {
        return view('admin.voting-results');
    })->name('admin.results.view');
    Route::get('/admin/api/results/{election}', [ResultsController::class, 'adminResults'])->name('admin.results');
    Route::post('/admin/results/{election}/export', [ResultsController::class, 'exportResults'])->name('results.export');
});

// Report routes
Route::middleware('auth')->group(function () {
    Route::get('/report-problem', function () {
        return view('report-problem');
    })->name('report.problem');
    Route::post('/report', [ReportController::class, 'store'])->name('report.store');
    Route::get('/admin/reports', [ReportController::class, 'index'])->middleware('role.admin')->name('reports.index');
    Route::get('/admin/reports/{report}', [ReportController::class, 'show'])->middleware('role.admin')->name('reports.show');
    Route::patch('/admin/reports/{report}/status', [ReportController::class, 'updateStatus'])->middleware('role.admin')->name('reports.updateStatus');
    Route::delete('/admin/reports/{report}', [ReportController::class, 'destroy'])->middleware('role.admin')->name('reports.destroy');
});

// Chat routes
Route::post('/chat/message', [ChatController::class, 'sendMessage'])->middleware('auth')->name('chat.send');
Route::get('/chat/responses', [ChatController::class, 'getChatResponses'])->name('chat.responses');
Route::middleware(['auth', 'role.admin'])->group(function () {
    Route::post('/admin/chat-responses', [ChatController::class, 'adminAddResponse'])->name('chat.add');
    Route::patch('/admin/chat-responses/{chatResponse}', [ChatController::class, 'adminUpdateResponse'])->name('chat.update');
    Route::delete('/admin/chat-responses/{chatResponse}', [ChatController::class, 'adminDeleteResponse'])->name('chat.delete');
});

// API Routes for AJAX
Route::middleware('auth')->group(function () {
    Route::get('/api/vote-history', function () {
        $voter_id = auth()->id();
        $voteHistory = \App\Models\Vote::where('voter_id', $voter_id)
            ->with(['election', 'candidate'])
            ->get()
            ->map(function ($vote) {
                return [
                    'election_id' => $vote->election_id,
                    'election_name' => $vote->election->title,
                    'election_date' => $vote->election->created_at->format('Y-m-d'),
                    'candidate_name' => $vote->candidate->name,
                    'candidate_party' => $vote->candidate->party,
                    'status' => $vote->election->getDisplayStatus(),
                    'voted_at' => $vote->created_at->format('Y-m-d H:i:s'),
                ];
            });
        
        return response()->json($voteHistory);
    })->name('api.vote-history');
});

require __DIR__.'/auth.php';
