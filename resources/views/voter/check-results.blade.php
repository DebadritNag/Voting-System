@extends('layouts.app')

@section('header')
<h1 class="text-2xl font-bold text-white">Election Results</h1>
@endsection

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="mb-8">
        <p class="text-gray-600 dark:text-gray-400">View results from completed elections</p>
    </div>

            <!-- Elections Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                @forelse($elections as $election)
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden border border-gray-200 dark:border-gray-700 hover:shadow-lg transition-shadow duration-300">
                        <!-- Election Status Badge -->
                        <div class="px-6 pt-6 pb-4 border-b border-gray-200 dark:border-gray-700">
                            <div class="flex items-start justify-between mb-3">
                                <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ $election->title }}</h2>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ 
                                    $election->getDisplayStatus() === 'Active' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' :
                                    ($election->getDisplayStatus() === 'Upcoming' ? 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200' :
                                    'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200')
                                }}">
                                    {{ $election->getDisplayStatus() }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2">{{ $election->description }}</p>
                        </div>

                        <!-- Election Details -->
                        <div class="p-6">
                            @if($election->getDisplayStatus() === 'Closed')
                                <!-- Results Declared Message -->
                                <div class="mb-6 p-4 bg-green-50 dark:bg-green-900 border border-green-200 dark:border-green-700 rounded-lg">
                                    <p class="text-sm text-green-800 dark:text-green-200 flex items-center gap-2">
                                        <i class="fas fa-check-circle"></i>
                                        <span>Results Declared</span>
                                    </p>
                                </div>

                                <!-- Results Summary -->
                                <div class="space-y-4 mb-6" id="results-{{ $election->id }}">
                                    <div class="text-center py-6">
                                        <p class="text-gray-600 dark:text-gray-400 text-sm animate-pulse">Loading results...</p>
                                    </div>
                                </div>

                                <!-- View Detailed Results Button -->
                                <button onclick="showDetailedResults({{ $election->id }})" class="w-full px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200 flex items-center justify-center gap-2">
                                    <i class="fas fa-chart-bar"></i>
                                    View Detailed Results
                                </button>
                            @elseif($election->getDisplayStatus() === 'Active')
                                <!-- Voting in Progress -->
                                <div class="p-4 bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg text-center">
                                    <p class="text-blue-800 dark:text-blue-200 text-sm flex items-center justify-center gap-2">
                                        <span class="inline-block animate-pulse">🗳️</span>
                                        <span>Voting in Progress</span>
                                    </p>
                                    <p class="text-xs text-blue-700 dark:text-blue-300 mt-2">Results will be available after voting ends</p>
                                </div>
                            @else
                                <!-- Upcoming Election -->
                                <div class="p-4 bg-yellow-50 dark:bg-yellow-900 border border-yellow-200 dark:border-yellow-700 rounded-lg text-center">
                                    <p class="text-yellow-800 dark:text-yellow-200 text-sm flex items-center justify-center gap-2">
                                        <i class="fas fa-clock"></i>
                                        <span>Voting Starts {{ $election->start_date->format('M d, Y') }}</span>
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <!-- Empty State -->
                    <div class="col-span-full">
                        <div class="max-w-md mx-auto text-center py-16 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-8">
                            <i class="fas fa-inbox text-5xl text-gray-400 mb-4"></i>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No Elections Yet</h3>
                            <p class="text-gray-600 dark:text-gray-400">Check back later for election results.</p>
                        </div>
                    </div>
        </div>
    @endforelse
</div>

<!-- Detailed Results Modal -->
<div id="detailedResultsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto border border-gray-200 dark:border-gray-700">
        <!-- Modal Header -->
        <div class="sticky top-0 p-6 border-b border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 flex items-center justify-between">
            <h2 id="detailedResultsTitle" class="text-2xl font-bold text-gray-900 dark:text-white"></h2>
            <button onclick="closeDetailedResults()" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 text-2xl">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Modal Content -->
        <div class="p-6">
            <!-- Winner Section -->
            <div class="mb-8 p-6 bg-gradient-to-r from-yellow-50 to-orange-50 dark:from-gray-700 dark:to-gray-600 rounded-xl border border-yellow-200 dark:border-yellow-700 text-center">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">🏆 Winner</h3>
                <div id="detailedWinner">
                    <p class="text-gray-600 dark:text-gray-400">Loading...</p>
                </div>
            </div>

            <!-- Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Votes per Candidate</h3>
                    <div class="relative h-80">
                        <canvas id="detailedBarChart"></canvas>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Vote Distribution</h3>
                    <div class="relative h-80">
                        <canvas id="detailedPieChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Results Table -->
            <div class="mb-6">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Detailed Results</h3>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">Rank</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">Candidate</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">Party</th>
                                <th class="px-6 py-3 text-right text-sm font-semibold text-gray-900 dark:text-white">Votes</th>
                                <th class="px-6 py-3 text-right text-sm font-semibold text-gray-900 dark:text-white">Percentage</th>
                            </tr>
                        </thead>
                        <tbody id="detailedResultsTable">
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Download Button -->
            <div class="flex gap-3">
                <button onclick="downloadResultsPDF()" class="flex-1 px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200 flex items-center justify-center gap-2">
                    <i class="fas fa-download"></i>
                    Download PDF
                </button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let detailedBarChart = null;
    let detailedPieChart = null;
    let currentDetailedElectionId = null;

    function showDetailedResults(electionId) {
        currentDetailedElectionId = electionId;
        document.getElementById('detailedResultsModal').classList.remove('hidden');
        loadDetailedResults(electionId);
    }

    function closeDetailedResults() {
        document.getElementById('detailedResultsModal').classList.add('hidden');
    }

    function loadDetailedResults(electionId) {
        fetch(`/api/results/${electionId}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('API Response:', data);
                
                // Validate response structure
                if (!data || (data.status === 'error')) {
                    throw new Error(data.message || 'Invalid response format');
                }
                
                // Check if we have candidates data
                if (!data.candidates || (typeof data.candidates !== 'object')) {
                    throw new Error('No candidates data received');
                }
                
                updateDetailedDisplay(data);
            })
            .catch(error => {
                console.error('Error loading results:', error);
                document.getElementById('detailedResultsTable').innerHTML = `
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-red-600 dark:text-red-400">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            Error loading results: ${error.message}
                        </td>
                    </tr>
                `;
                document.getElementById('detailedWinner').innerHTML = `
                    <p class="text-red-600 dark:text-red-400">Failed to load results. Please try again.</p>
                `;
            });
    }

    function updateDetailedDisplay(data) {
        // Handle both old and new response formats
        const election = data.election || {};
        
        // Ensure candidates is always an array
        let candidates = [];
        if (Array.isArray(data.candidates)) {
            candidates = data.candidates;
        } else if (data.candidates && typeof data.candidates === 'object') {
            // Convert object to array if needed
            candidates = Object.values(data.candidates);
        }
        
        const winner = data.winner || (candidates.length > 0 ? candidates[0] : null);
        const totalVotes = data.totalVotes || 0;

        // Update header
        const title = election.title || (typeof election === 'string' ? 'Election Results' : 'Election Results');
        document.getElementById('detailedResultsTitle').textContent = title;

        // Update winner
        if (winner) {
            const winnerParty = winner.party || 'Independent';
            document.getElementById('detailedWinner').innerHTML = `
                <h4 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">${winner.name}</h4>
                <p class="text-gray-600 dark:text-gray-400 mb-4">Party: <span class="font-semibold text-lg">${winnerParty}</span></p>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white dark:bg-gray-700 p-4 rounded-lg">
                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-1">Total Votes</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">${winner.votes || 0}</p>
                    </div>
                    <div class="bg-white dark:bg-gray-700 p-4 rounded-lg">
                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-1">Vote Share</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">${winner.percentage || 0}%</p>
                    </div>
                </div>
            `;
        } else {
            document.getElementById('detailedWinner').innerHTML = `
                <p class="text-gray-600 dark:text-gray-400">No votes recorded yet</p>
            `;
        }

        // Update table
        const tableBody = document.getElementById('detailedResultsTable');
        tableBody.innerHTML = '';
        const medals = ['🥇', '🥈', '🥉'];
        
        if (candidates.length === 0) {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td colspan="5" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                    No candidates or votes available
                </td>
            `;
            tableBody.appendChild(row);
        } else {
            candidates.forEach((candidate, index) => {
                const row = document.createElement('tr');
                row.className = 'border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700';
                const candidateParty = candidate.party || 'Independent';
                const candidateVotes = candidate.votes || 0;
                const candidatePercentage = candidate.percentage || 0;
                row.innerHTML = `
                    <td class="px-6 py-3 text-sm font-semibold text-gray-900 dark:text-white">
                        ${index < 3 ? medals[index] : ''} <span class="text-gray-600 dark:text-gray-400">Rank ${index + 1}</span>
                    </td>
                    <td class="px-6 py-3 text-sm font-semibold text-gray-900 dark:text-white">${candidate.name}</td>
                    <td class="px-6 py-3 text-sm text-gray-600 dark:text-gray-400">${candidateParty}</td>
                    <td class="px-6 py-3 text-sm font-semibold text-gray-900 dark:text-white text-right">${candidateVotes}</td>
                    <td class="px-6 py-3 text-sm text-gray-600 dark:text-gray-400 text-right">${candidatePercentage}%</td>
                `;
                tableBody.appendChild(row);
            });
        }

        // Update charts
        if (candidates.length > 0) {
            updateDetailedCharts(candidates);
        }
    }

    function updateDetailedCharts(candidates) {
        const labels = candidates.map(c => c.name);
        const votes = candidates.map(c => c.votes);
        
        const ctx1 = document.getElementById('detailedBarChart').getContext('2d');
        const ctx2 = document.getElementById('detailedPieChart').getContext('2d');

        if (detailedBarChart) detailedBarChart.destroy();
        if (detailedPieChart) detailedPieChart.destroy();

        detailedBarChart = new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Votes',
                    data: votes,
                    backgroundColor: '#3b82f6',
                    borderColor: '#1d4ed8',
                    borderWidth: 1,
                    borderRadius: 6,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#111827'
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: document.documentElement.classList.contains('dark') ? '#9ca3af' : '#6b7280'
                        },
                        grid: {
                            color: document.documentElement.classList.contains('dark') ? '#374151' : '#e5e7eb'
                        }
                    },
                    y: {
                        ticks: {
                            color: document.documentElement.classList.contains('dark') ? '#9ca3af' : '#6b7280'
                        },
                        grid: {
                            color: document.documentElement.classList.contains('dark') ? '#374151' : '#e5e7eb'
                        }
                    }
                }
            }
        });

        detailedPieChart = new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: votes,
                    backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'],
                    borderColor: document.documentElement.classList.contains('dark') ? '#1f2937' : '#ffffff',
                    borderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#111827',
                            padding: 15,
                        }
                    }
                }
            }
        });
    }

    function downloadResultsPDF() {
        const title = document.getElementById('detailedResultsTitle').textContent;
        const filename = `results_${currentDetailedElectionId}.txt`;
        
        fetch(`/api/results/${currentDetailedElectionId}`)
            .then(response => {
                if (!response.ok) throw new Error('Failed to fetch results');
                return response.json();
            })
            .then(data => {
                const election = data.election || {};
                
                // Ensure candidates is always an array
                let candidates = [];
                if (Array.isArray(data.candidates)) {
                    candidates = data.candidates;
                } else if (data.candidates && typeof data.candidates === 'object') {
                    candidates = Object.values(data.candidates);
                }
                
                const winner = data.winner || (candidates.length > 0 ? candidates[0] : null);
                const totalVotes = data.totalVotes || 0;
                
                let content = `ELECTION RESULTS\n`;
                content += `================\n\n`;
                content += `Election: ${election.title || 'Election Results'}\n`;
                content += `Status: ${election.status || 'Unknown'}\n`;
                content += `Downloaded: ${new Date().toLocaleString()}\n\n`;
                
                content += `WINNER\n`;
                content += `------\n`;
                if (winner) {
                    content += `🏆 ${winner.name}\n`;
                    content += `Party: ${winner.party || 'Independent'}\n`;
                    content += `Votes: ${winner.votes || 0}\n`;
                    content += `Share: ${winner.percentage || 0}%\n\n`;
                }
                
                content += `ALL RESULTS\n`;
                content += `-----------\n`;
                if (candidates.length === 0) {
                    content += `No candidates or votes available\n`;
                } else {
                    candidates.forEach((candidate, index) => {
                        const medals = ['🥇', '🥈', '🥉', '  '];
                        content += `\n${medals[index] || ''} Rank ${index + 1}\n`;
                        content += `Name: ${candidate.name}\n`;
                        content += `Party: ${candidate.party || 'Independent'}\n`;
                        content += `Votes: ${candidate.votes || 0}\n`;
                        content += `Share: ${candidate.percentage || 0}%\n`;
                    });
                }

                // Download as text file
                const element = document.createElement('a');
                element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(content));
                element.setAttribute('download', filename);
                element.style.display = 'none';
                document.body.appendChild(element);
                element.click();
                document.body.removeChild(element);
            })
            .catch(error => {
                console.error('Error downloading results:', error);
                alert('Unable to download results. Please try again.');
            });
    }

    // Load summary results on page load
    document.addEventListener('DOMContentLoaded', function() {
        const elections = document.querySelectorAll('[id^="results-"]');
        elections.forEach(el => {
            const electionId = el.id.replace('results-', '');
            fetch(`/api/results/${electionId}`)
                .then(response => {
                    if (!response.ok) throw new Error(`HTTP ${response.status}`);
                    return response.json();
                })
                .then(data => {
                    const winner = data.winner || (data.candidates && data.candidates[0]);
                    if (winner) {
                        el.innerHTML = `
                            <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">Winner</p>
                                <h4 class="text-lg font-bold text-gray-900 dark:text-white">${winner.name}</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">${winner.party || 'Independent'}</p>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white mt-2">${winner.votes} votes (${winner.percentage}%)</p>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.warn(`Could not load results for election ${electionId}:`, error);
                    el.innerHTML = `<p class="text-gray-600 dark:text-gray-400 text-sm">Loading results...</p>`;
                });
        });
    });
</script>
@endsection
