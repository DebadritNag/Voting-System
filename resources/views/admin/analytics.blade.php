@extends('layouts.app')

@section('header')
<h1 class="text-2xl font-bold text-white">Analytics Dashboard</h1>
@endsection

@section('content')

            <!-- Last Updated Info -->
            <div class="mb-6 flex justify-between items-center">
                <div class="text-sm text-gray-600 dark:text-gray-400">
                    <span class="inline-block animate-pulse">🔄</span>
                    Last Updated: <span class="font-semibold">{{ $lastUpdated->format('Y-m-d H:i:s') }}</span>
                </div>
                
                <!-- Export Button -->
                <div class="flex gap-3">
                    <form action="{{ route('analytics.export') }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="format" value="csv">
                        <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 flex items-center gap-2">
                            <i class="fas fa-download"></i>
                            <span>CSV</span>
                        </button>
                    </form>
                    <form action="{{ route('analytics.export') }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="format" value="pdf">
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors duration-200 flex items-center gap-2">
                            <i class="fas fa-file-pdf"></i>
                            <span>PDF</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Overview Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
                <!-- Total Voters Card -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-1">Total Voters</p>
                            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $totalVoters }}</h3>
                        </div>
                        <div class="text-4xl text-blue-500">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>

                <!-- Votes Cast Card -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-1">Votes Cast</p>
                            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $totalVotesCast }}</h3>
                        </div>
                        <div class="text-4xl text-green-500">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>

                <!-- Turnout Percentage Card -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-1">Turnout %</p>
                            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $turnoutPercentage }}%</h3>
                        </div>
                        <div class="text-4xl text-purple-500">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                    </div>
                </div>

                <!-- Reported Problems Card -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-1">Reported Issues</p>
                            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $reportedProblems }}</h3>
                        </div>
                        <div class="text-4xl text-red-500">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-8">
                <!-- Voter Turnout Chart -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Voter Turnout by Election</h2>
                    <div class="relative h-80">
                        <canvas id="turnoutChart"></canvas>
                    </div>
                </div>

                <!-- Vote Distribution Chart -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Top Candidates by Votes</h2>
                    <div class="relative h-80">
                        <canvas id="voteChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Problem Reports by Category -->
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                <!-- Problem Category Chart -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Problems by Category</h2>
                    <div class="relative h-80">
                        <canvas id="problemChart"></canvas>
                    </div>
                </div>

                <!-- Problem Status Breakdown -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Problem Status</h2>
                    <div class="space-y-4">
                        @foreach(['Pending' => 'text-yellow-600', 'Reviewed' => 'text-blue-600', 'Resolved' => 'text-green-600'] as $status => $color)
                            <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <span class="font-medium text-gray-900 dark:text-white">{{ $status }}</span>
                                <span class="text-lg font-bold {{ $color }}">
                                    {{ $problemStatus[$status] ?? 0 }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Voter Turnout Chart
    const turnoutCtx = document.getElementById('turnoutChart').getContext('2d');
    new Chart(turnoutCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($turnoutData->pluck('name')) !!},
            datasets: [{
                label: 'Turnout Percentage (%)',
                data: {!! json_encode($turnoutData->pluck('percentage')) !!},
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true,
                pointRadius: 5,
                pointBackgroundColor: '#3b82f6',
                pointHoverRadius: 7,
                borderWidth: 2,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        color: document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#111827'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        color: document.documentElement.classList.contains('dark') ? '#9ca3af' : '#6b7280'
                    },
                    grid: {
                        color: document.documentElement.classList.contains('dark') ? '#374151' : '#e5e7eb'
                    }
                },
                x: {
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

    // Vote Distribution Chart
    const voteCtx = document.getElementById('voteChart').getContext('2d');
    new Chart(voteCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($voteDistributionData->pluck('name')) !!},
            datasets: [{
                label: 'Total Votes',
                data: {!! json_encode($voteDistributionData->pluck('votes')) !!},
                backgroundColor: [
                    '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6',
                    '#ec4899', '#14b8a6', '#f97316', '#06b6d4', '#6366f1'
                ],
                borderColor: [
                    '#1d4ed8', '#059669', '#d97706', '#dc2626', '#7c3aed',
                    '#be185d', '#0d9488', '#ea580c', '#0891b2', '#4f46e5'
                ],
                borderWidth: 1,
                borderRadius: 6,
            }],
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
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

    // Problem Category Chart
    const problemCtx = document.getElementById('problemChart').getContext('2d');
    new Chart(problemCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($problemData->pluck('category')) !!},
            datasets: [{
                label: 'Number of Reports',
                data: {!! json_encode($problemData->pluck('count')) !!},
                backgroundColor: [
                    '#ff6b6b', '#ff9999', '#ffb3b3', '#ffd6d6',
                    '#ffa500', '#ffb84d', '#ffcc99', '#ffe6cc',
                    '#ffd700', '#ffed4e', '#ffff99', '#ffffcc',
                ],
                borderColor: document.documentElement.classList.contains('dark') ? '#1f2937' : '#ffffff',
                borderWidth: 2,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: {
                        color: document.documentElement.classList.contains('dark') ? '#f3f4f6' : '#111827',
                        padding: 15,
                    }
                }
            }
        }
    });
</script>

<!-- Fade-in animation -->
<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    main > * {
        animation: fadeIn 0.5s ease-in-out forwards;
    }
    
    main > *:nth-child(2) {
        animation-delay: 0.1s;
    }
    
    main > *:nth-child(3) {
        animation-delay: 0.2s;
    }
</style>
@endsection
