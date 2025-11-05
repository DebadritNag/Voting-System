@extends('layouts.app')

@section('header')
<h1 class="text-2xl font-bold text-white">Admin Dashboard</h1>
@endsection

@section('content')
<!-- Admin Dashboard Container -->
<div class="space-y-6">

    <!-- Key Metrics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        <!-- Total Voters -->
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

        <!-- Total Votes Cast -->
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

        <!-- Active Elections -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-1">Active Elections</p>
                    <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $activeElections }}</h3>
                </div>
                <div class="text-4xl text-yellow-500">
                    <i class="fas fa-ballot"></i>
                </div>
            </div>
        </div>

        <!-- Closed Elections -->
        <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md hover:shadow-lg transition-shadow duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-1">Closed Elections</p>
                    <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $closedElections }}</h3>
                </div>
                <div class="text-4xl text-purple-500">
                    <i class="fas fa-check"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Elections Section -->
    <div>
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">📊 Top Elections by Participation</h2>
            <a href="{{ route('elections.index') }}" class="text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-semibold">View All</a>
        </div>

        @if($topElections->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                @foreach($topElections as $election)
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 hover:shadow-lg transition-shadow duration-300">
                        <div class="flex items-start justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white flex-1">{{ $election->title }}</h3>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200">
                                {{ $election->status }}
                            </span>
                        </div>
                        
                        <div class="space-y-3">
                            <div>
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Participation</span>
                                    <span class="text-sm font-semibold text-gray-900 dark:text-white">{{ isset($electionParticipation[$election->id]) ? $electionParticipation[$election->id]['percentage'] : 0 }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ isset($electionParticipation[$election->id]) ? $electionParticipation[$election->id]['percentage'] : 0 }}%"></div>
                                </div>
                            </div>
                            
                            <p class="text-sm text-gray-600 dark:text-gray-400">
                                <i class="fas fa-user-check"></i>
                                {{ isset($electionParticipation[$election->id]) ? $electionParticipation[$election->id]['voteCount'] : 0 }} votes cast
                            </p>
                        </div>

                        <a href="{{ route('elections.show', $election->id) }}" class="mt-4 block px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200 text-center">
                            View Details
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white dark:bg-gray-800 rounded-xl p-12 text-center">
                <i class="fas fa-chart-bar text-4xl text-gray-400 mb-4"></i>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No Elections Yet</h3>
                <p class="text-gray-600 dark:text-gray-400">Create an election to get started.</p>
            </div>
        @endif
    </div>

    <!-- Recent Votes Section -->
    <div>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">🗳️ Recent Votes</h2>

        @if($recentVotes->count() > 0)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-700">
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Election</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Voter</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Voted For</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentVotes as $vote)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-white">{{ $vote->election->title }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $vote->voter->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $vote->candidate->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $vote->created_at->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="bg-white dark:bg-gray-800 rounded-xl p-12 text-center">
                <i class="fas fa-inbox text-4xl text-gray-400 mb-4"></i>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No Recent Votes</h3>
                <p class="text-gray-600 dark:text-gray-400">Votes will appear here as they are cast.</p>
            </div>
        @endif
    </div>

    <!-- Quick Links Section -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="{{ route('elections.index') }}" class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 group">
            <div class="flex items-center gap-4">
                <div class="text-3xl text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform">
                    <i class="fas fa-ballot"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">Manage Elections</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Create and manage elections</p>
                </div>
            </div>
        </a>

        <a href="{{ route('analytics.index') }}" class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 group">
            <div class="flex items-center gap-4">
                <div class="text-3xl text-purple-600 dark:text-purple-400 group-hover:scale-110 transition-transform">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 dark:text-white group-hover:text-purple-600 dark:group-hover:text-purple-400">Analytics</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">View detailed analytics</p>
                </div>
            </div>
        </a>

        <a href="{{ route('reports.index') }}" class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 group">
            <div class="flex items-center gap-4">
                <div class="text-3xl text-red-600 dark:text-red-400 group-hover:scale-110 transition-transform">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 dark:text-white group-hover:text-red-600 dark:group-hover:text-red-400">Reports</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">View reported issues</p>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
