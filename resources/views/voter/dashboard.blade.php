@extends('layouts.app')

@section('content')
<!-- Header -->
<div class="mb-8">
    <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">Welcome, {{ Auth::user()->name }}</h1>
    <p class="text-gray-600 dark:text-gray-400">Your voting dashboard and election overview</p>
</div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <!-- Upcoming Elections -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-1">Upcoming Elections</p>
                            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $upcomingElections->count() }}</h3>
                        </div>
                        <div class="text-4xl text-yellow-500">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Total Votes Cast -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-1">Total Votes Cast</p>
                            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $userVotes->count() }}</h3>
                        </div>
                        <div class="text-4xl text-green-500">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>

                <!-- Active Elections -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-1">Active Elections</p>
                            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $activeElections->count() }}</h3>
                        </div>
                        <div class="text-4xl text-blue-500">
                            <i class="fas fa-ballot"></i>
                        </div>
                    </div>
                </div>

                <!-- Closed Elections -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium mb-1">Completed Elections</p>
                            <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $closedElections->count() }}</h3>
                        </div>
                        <div class="text-4xl text-purple-500">
                            <i class="fas fa-check"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upcoming Elections Section -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">📅 Upcoming Elections</h2>
                    <a href="{{ route('elections.index') }}" class="text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-semibold">View All</a>
                </div>

                @if($upcomingElections->count() > 0)
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        @foreach($upcomingElections as $election)
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-lg transition-shadow duration-300">
                                <!-- Header -->
                                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                                    <div class="flex items-start justify-between mb-3">
                                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $election->title }}</h3>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200">
                                            <span class="inline-block mr-1">⏳</span> Coming Soon
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2">{{ $election->description }}</p>
                                </div>

                                <!-- Content -->
                                <div class="p-6">
                                    <!-- Dates -->
                                    <div class="mb-4 space-y-2">
                                        <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                                            <i class="fas fa-calendar-check text-yellow-500"></i>
                                            <span>Starts: <span class="font-semibold text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($election->start_date)->format('d M Y, h:i A') }}</span></span>
                                        </div>
                                        <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                                            <i class="fas fa-calendar-times text-gray-500"></i>
                                            <span>Ends: <span class="font-semibold text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($election->end_date)->format('d M Y, h:i A') }}</span></span>
                                        </div>
                                    </div>

                                    <!-- Candidates Count -->
                                    <div class="mb-4 p-3 bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg">
                                        <p class="text-sm text-blue-800 dark:text-blue-200">
                                            <strong>{{ $election->candidates()->count() }}</strong> candidate{{ $election->candidates()->count() !== 1 ? 's' : '' }}
                                        </p>
                                    </div>

                                    <!-- Information Message -->
                                    <div class="mb-4 p-3 bg-gray-50 dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg">
                                        <p class="text-sm text-gray-700 dark:text-gray-300 flex items-center gap-2">
                                            <i class="fas fa-info-circle text-gray-500"></i>
                                            <span>This election hasn't started yet. You'll be able to vote once it begins.</span>
                                        </p>
                                    </div>

                                    <!-- View Details Button -->
                                    <a href="{{ route('elections.show', $election->id) }}" class="w-full block px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white font-medium rounded-lg transition-colors duration-200 text-center">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-12 text-center">
                        <i class="fas fa-calendar-times text-4xl text-gray-400 mb-4"></i>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No Upcoming Elections</h3>
                        <p class="text-gray-600 dark:text-gray-400">Check back later for new elections to participate in.</p>
                    </div>
                @endif
            </div>

            <!-- Active Elections Section -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">🗳️ Active Elections</h2>
                    <a href="{{ route('elections.index') }}" class="text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-semibold">View All</a>
                </div>

                @if($activeElections->count() > 0)
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        @foreach($activeElections as $election)
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-lg transition-shadow duration-300">
                                <!-- Header -->
                                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                                    <div class="flex items-start justify-between mb-3">
                                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $election->title }}</h3>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">
                                            <span class="inline-block animate-pulse mr-1">🔴</span> Active
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2">{{ $election->description }}</p>
                                </div>

                                <!-- Content -->
                                <div class="p-6">
                                    <!-- Candidates Count -->
                                    <div class="mb-4">
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Candidates: <span class="font-semibold text-gray-900 dark:text-white">{{ $election->candidates()->count() }}</span></p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Votes Cast: <span class="font-semibold text-gray-900 dark:text-white">{{ $election->votes_count }}</span></p>
                                    </div>

                                    <!-- Your Vote Status -->
                                    @if(isset($userVotes[$election->id]))
                                        <div class="mb-4 p-3 bg-green-50 dark:bg-green-900 border border-green-200 dark:border-green-700 rounded-lg">
                                            <p class="text-sm text-green-800 dark:text-green-200 flex items-center gap-2">
                                                <i class="fas fa-check-circle"></i>
                                                <span>You voted for <strong>{{ $userVotes[$election->id]->candidate->name }}</strong></span>
                                            </p>
                                        </div>
                                    @else
                                        <div class="mb-4 p-3 bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg">
                                            <p class="text-sm text-blue-800 dark:text-blue-200 flex items-center gap-2">
                                                <i class="fas fa-info-circle"></i>
                                                <span>You haven't voted yet in this election</span>
                                            </p>
                                        </div>
                                    @endif

                                    <!-- Vote Button -->
                                    @if(!isset($userVotes[$election->id]))
                                        <a href="{{ route('elections.show', $election->id) }}" class="w-full block px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200 text-center">
                                            Vote Now
                                        </a>
                                    @else
                                        <a href="{{ route('elections.show', $election->id) }}" class="w-full block px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg transition-colors duration-200 text-center">
                                            View Details
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-12 text-center">
                        <i class="fas fa-calendar text-4xl text-gray-400 mb-4"></i>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No Active Elections</h3>
                        <p class="text-gray-600 dark:text-gray-400">Check back later for new elections to vote in.</p>
                    </div>
                @endif
            </div>

            <!-- Closed Elections Section -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">✅ Completed Elections</h2>
                    <a href="{{ route('results.index') }}" class="text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-semibold">View All Results</a>
                </div>

                @if($closedElections->count() > 0)
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        @foreach($closedElections->take(4) as $election)
                            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-lg transition-shadow duration-300">
                                <!-- Header -->
                                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                                    <div class="flex items-start justify-between mb-3">
                                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $election->title }}</h3>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                                            Closed
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2">{{ $election->description }}</p>
                                </div>

                                <!-- Content -->
                                <div class="p-6">
                                    <!-- Election Stats -->
                                    <div class="mb-4">
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Total Votes: <span class="font-semibold text-gray-900 dark:text-white">{{ $election->votes_count }}</span></p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Candidates: <span class="font-semibold text-gray-900 dark:text-white">{{ $election->candidates()->count() }}</span></p>
                                    </div>

                                    <!-- Your Vote Status -->
                                    @if(isset($userVotes[$election->id]))
                                        <div class="mb-4 p-3 bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg">
                                            <p class="text-sm text-blue-800 dark:text-blue-200 flex items-center gap-2">
                                                <i class="fas fa-check"></i>
                                                <span>You voted for <strong>{{ $userVotes[$election->id]->candidate->name }}</strong></span>
                                            </p>
                                        </div>
                                    @endif

                                    <!-- View Results Button -->
                                    <a href="{{ route('results.index') }}" class="w-full block px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg transition-colors duration-200 text-center">
                                        View Results
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-12 text-center">
                        <i class="fas fa-inbox text-4xl text-gray-400 mb-4"></i>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No Completed Elections</h3>
                        <p class="text-gray-600 dark:text-gray-400">Results will appear here when elections are completed.</p>
                    </div>
                @endif
            </div>

            <!-- Quick Links -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <a href="{{ route('vote.history') }}" class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 hover:shadow-lg transition-all duration-300 group">
                    <div class="flex items-center gap-4">
                        <div class="text-3xl text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform">
                            <i class="fas fa-history"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400">Vote History</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">View your voting records</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('results.index') }}" class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 hover:shadow-lg transition-all duration-300 group">
                    <div class="flex items-center gap-4">
                        <div class="text-3xl text-purple-600 dark:text-purple-400 group-hover:scale-110 transition-transform">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 dark:text-white group-hover:text-purple-600 dark:group-hover:text-purple-400">Check Results</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">View election results</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('report.problem') }}" class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 hover:shadow-lg transition-all duration-300 group">
                    <div class="flex items-center gap-4">
                        <div class="text-3xl text-red-600 dark:text-red-400 group-hover:scale-110 transition-transform">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 dark:text-white group-hover:text-red-600 dark:group-hover:text-red-400">Report Issue</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">Report a problem</p>
                        </div>
                    </div>
                </a>
            </div>
@endsection
