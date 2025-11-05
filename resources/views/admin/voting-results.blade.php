@extends('layouts.app')

@section('header')
<h1 class="text-2xl font-bold text-white">Voting Results</h1>
@endsection

@section('content')
<!-- Elections List -->
<div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
    @forelse(\App\Models\Election::all() as $election)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300 overflow-hidden">
            <!-- Election Header -->
            <div class="p-6">
                <div class="flex items-start justify-between mb-3">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $election->title }}</h3>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ 
                        $election->getDisplayStatus() === 'Active' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 animate-pulse' :
                        ($election->getDisplayStatus() === 'Upcoming' ? 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200' :
                        'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200')
                    }}">
                        @if($election->getDisplayStatus() === 'Active')
                            <span class="inline-block animate-pulse mr-1">🔴</span> Live
                        @else
                            {{ $election->getDisplayStatus() }}
                        @endif
                    </span>
                </div>
                <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2">{{ $election->description }}</p>
            </div>

            <!-- Election Info -->
            <div class="p-6 space-y-3 text-sm">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600 dark:text-gray-400">Start Date:</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $election->start_date->format('M d, Y') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600 dark:text-gray-400">End Date:</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $election->end_date->format('M d, Y') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600 dark:text-gray-400">Candidates:</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $election->candidates()->count() }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600 dark:text-gray-400">Total Votes:</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $election->votes()->count() }}</span>
                </div>
            </div>

            <!-- Action Button -->
            <div class="p-6 bg-gray-50 dark:bg-gray-700">
                <button onclick="loadElectionResults({{ $election->id }})" class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200 flex items-center justify-center gap-2">
                    <i class="fas fa-chart-bar"></i>
                    View Results
                </button>
            </div>
        </div>
    @empty
        <div class="col-span-full text-center py-12 bg-white dark:bg-gray-800 rounded-xl">
            <i class="fas fa-inbox text-4xl text-gray-400 mb-4"></i>
            <p class="text-gray-600 dark:text-gray-400">No elections found</p>
        </div>
    @endforelse
</div>

<!-- Results Modal -->
<div id="resultsModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
        <!-- Modal Header -->
        <div class="sticky top-0 p-6 border-b border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 flex items-center justify-between">
            <div>
                <h2 id="resultsTitle" class="text-2xl font-bold text-gray-900 dark:text-white"></h2>
                <p id="resultStatus" class="text-sm text-gray-600 dark:text-gray-400 mt-1"></p>
            </div>
            <button onclick="closeResults()" class="text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 text-2xl">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Modal Content -->
        <div class="p-6">
            <!-- Live Update Badge -->
            <div id="liveUpdateBadge" class="mb-6 hidden">
                <span class="inline-block px-3 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-full text-sm font-semibold">
                    <span class="inline-block animate-pulse mr-1">🔄</span> Auto-updating...
                </span>
            </div>

            <!-- Refresh and Export Buttons -->
            <div class="flex flex-wrap gap-3 mb-6">
                <button onclick="refreshResults()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 flex items-center gap-2">
                    <i class="fas fa-redo"></i>
                    Refresh Data
                </button>
                <button onclick="exportResults('csv')" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200 flex items-center gap-2">
                    <i class="fas fa-download"></i>
                    CSV
                </button>
                <button onclick="exportResults('pdf')" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors duration-200 flex items-center gap-2">
                    <i class="fas fa-file-pdf"></i>
                    PDF
                </button>
            </div>

            <!-- Winner Section -->
            <div id="winnerSection" class="mb-8 p-6 bg-gradient-to-r from-yellow-50 to-orange-50 dark:from-gray-700 dark:to-gray-600 rounded-xl border border-yellow-200 dark:border-yellow-700">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">🏆 Winner</h3>
                <div id="winnerContent" class="text-center">
                    <p class="text-gray-600 dark:text-gray-400">Loading...</p>
                </div>
            </div>

            <!-- Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Votes per Candidate</h3>
                    <div class="relative h-80">
                        <canvas id="resultBarChart"></canvas>
                    </div>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Vote Distribution</h3>
                    <div class="relative h-80">
                        <canvas id="resultPieChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Results Table -->
            <div>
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
                        <tbody id="resultsTableBody">
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">Loading...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Last Updated -->
            <div id="lastUpdatedDiv" class="mt-6 text-xs text-gray-600 dark:text-gray-400 text-center"></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let barChart = null;
    let pieChart = null;
    let currentElectionId = null;
    let autoRefreshInterval = null;

    function loadElectionResults(electionId) {
        currentElectionId = electionId;
        document.getElementById('resultsModal').classList.remove('hidden');
        refreshResults();
        
        // Auto-refresh every 5 seconds
        if (autoRefreshInterval) clearInterval(autoRefreshInterval);
        autoRefreshInterval = setInterval(() => {
            if (!document.getElementById('resultsModal').classList.contains('hidden')) {
                refreshResults();
            }
        }, 5000);
    }

    function closeResults() {
        document.getElementById('resultsModal').classList.add('hidden');
        if (autoRefreshInterval) clearInterval(autoRefreshInterval);
    }

    function refreshResults() {
        if (!currentElectionId) return;

        fetch(`/admin/api/results/${currentElectionId}`)
            .then(response => response.json())
            .then(data => {
                updateResultsDisplay(data);
            })
            .catch(error => {
                console.error('Error fetching results:', error);
                showNotification('Error loading results', 'error');
            });
    }

    function updateResultsDisplay(data) {
        const election = data.election;
        const candidates = data.candidates;
        const winner = data.winner;
        const status = data.status;

        // Update header
        document.getElementById('resultsTitle').textContent = election.title;
        document.getElementById('resultStatus').textContent = `Status: ${status}`;

        // Show live update badge if active
        const badge = document.getElementById('liveUpdateBadge');
        if (status === 'Active') {
            badge.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
        }

        // Update winner section
        if (winner) {
            document.getElementById('winnerContent').innerHTML = `
                <h4 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">${winner.name}</h4>
                <p class="text-gray-600 dark:text-gray-400 mb-3">Party: <span class="font-semibold">${winner.party}</span></p>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white dark:bg-gray-700 p-3 rounded-lg">
                        <p class="text-gray-600 dark:text-gray-400 text-sm">Votes</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">${winner.votes}</p>
                    </div>
                    <div class="bg-white dark:bg-gray-700 p-3 rounded-lg">
                        <p class="text-gray-600 dark:text-gray-400 text-sm">Percentage</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white">${winner.percentage}%</p>
                    </div>
                </div>
            `;
        }

        // Update table
        const tableBody = document.getElementById('resultsTableBody');
        tableBody.innerHTML = '';
        const medals = ['🥇', '🥈', '🥉'];
        
        candidates.forEach((candidate, index) => {
            const row = document.createElement('tr');
            row.className = index % 2 === 0 ? 'border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700' : 'border-b border-gray-200 dark:border-gray-700';
            row.innerHTML = `
                <td class="px-6 py-3 text-sm font-semibold text-gray-900 dark:text-white">
                    ${index < 3 ? medals[index] + ' ' : ''}<span class="text-gray-600 dark:text-gray-400">Rank ${index + 1}</span>
                </td>
                <td class="px-6 py-3 text-sm font-semibold text-gray-900 dark:text-white">${candidate.name}</td>
                <td class="px-6 py-3 text-sm text-gray-600 dark:text-gray-400">${candidate.party}</td>
                <td class="px-6 py-3 text-sm font-semibold text-gray-900 dark:text-white text-right">${candidate.votes}</td>
                <td class="px-6 py-3 text-sm text-gray-600 dark:text-gray-400 text-right">${candidate.percentage}%</td>
            `;
            tableBody.appendChild(row);
        });

        // Update charts
        updateCharts(candidates, data.totalVotes);

        // Update last updated time
        document.getElementById('lastUpdatedDiv').textContent = `Last Updated: ${data.timestamp}`;
    }

    function updateCharts(candidates, totalVotes) {
        const labels = candidates.map(c => c.name);
        const votes = candidates.map(c => c.votes);
        const ctx1 = document.getElementById('resultBarChart').getContext('2d');
        const ctx2 = document.getElementById('resultPieChart').getContext('2d');

        // Destroy existing charts
        if (barChart) barChart.destroy();
        if (pieChart) pieChart.destroy();

        barChart = new Chart(ctx1, {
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

        pieChart = new Chart(ctx2, {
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

    function exportResults(format) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/results/${currentElectionId}/export`;
        form.innerHTML = `
            @csrf
            <input type="hidden" name="format" value="${format}">
        `;
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
    }

    function showNotification(message, type = 'success') {
        // Simple notification (can be replaced with a toast library)
        console.log(`[${type.toUpperCase()}] ${message}`);
    }
</script>
@endsection
