@extends('layouts.app')

@section('header')
<h1 class="text-2xl font-bold text-white">{{ __('messages.elections') }}</h1>
@endsection

@section('content')
<div class="space-y-8">
    <!-- Success Message -->
    @if(session('success'))
        <div class="relative bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-300 px-6 py-4 rounded-lg shadow-lg" role="alert">
            <div class="flex items-center gap-3">
                <i class="fas fa-check-circle text-2xl"></i>
                <div>
                    <strong class="font-bold">Success!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            </div>
        </div>
    @endif

    <!-- Create Button -->
    <div class="flex justify-end">
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('elections.create') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-pink-600 to-purple-600 hover:from-pink-700 hover:to-purple-700 text-white font-semibold rounded-lg shadow-lg dark:shadow-lg dark:shadow-pink-500/40 hover:shadow-xl dark:hover:shadow-xl dark:hover:shadow-pink-500/60 transform hover:scale-105 transition-all">
                <i class="fas fa-plus-circle mr-2"></i>
                {{ __('messages.create_election') }}
            </a>
        @endif
    </div>

    @if($elections->count() > 0)
    <!-- Election Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($elections as $election)
                    @php
                        $displayStatus = $election->getDisplayStatus();
                        $gradientClass = match($displayStatus) {
                            'Upcoming' => 'bg-gradient-to-br from-yellow-500 to-orange-600',
                            'Active' => 'bg-gradient-to-br from-blue-500 to-blue-600',
                            default => 'bg-gradient-to-br from-gray-400 to-gray-500'
                        };
                        $badgeClass = match($displayStatus) {
                            'Upcoming' => 'bg-orange-500 text-white shadow-lg shadow-orange-600/50',
                            'Active' => 'bg-green-600 text-white shadow-lg shadow-green-600/50',
                            default => 'bg-gray-600 text-white shadow-lg shadow-gray-600/50'
                        };
                        $badgeText = match($displayStatus) {
                            'Upcoming' => '⏰ Upcoming',
                            'Active' => '🟢 Active',
                            default => '⚫ Closed'
                        };
                    @endphp
                    <div class="relative bg-gradient-to-br from-[#1a1037]/70 via-[#2b145a]/70 to-[#0f172a]/70 dark:bg-gradient-to-br dark:from-[#1a1037]/70 dark:via-[#2b145a]/70 dark:to-[#0f172a]/70 backdrop-blur-md rounded-2xl shadow-2xl dark:shadow-purple-900/30 hover:shadow-2xl dark:hover:shadow-purple-900/50 hover:scale-[1.02] transition-all duration-300 overflow-hidden group border border-white/10 dark:border-purple-500/20 ring-1 ring-white/5">
                        <!-- Glassmorphic overlay gradient for depth -->
                        <div class="absolute inset-0 bg-gradient-to-br from-pink-700/5 via-purple-700/5 to-transparent pointer-events-none"></div>

                        <!-- Card Header: Subtle gradient overlay with soft glow -->
                        <div class="relative h-40 bg-gradient-to-br from-pink-700/15 via-purple-700/10 to-transparent overflow-hidden border-b border-white/5 dark:border-purple-500/20">
                            <!-- Inner glow effect -->
                            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="background: radial-gradient(circle at 30% 70%, rgba(236, 72, 153, 0.15), transparent 50%)"></div>
                            <!-- Status Badge: Glowing pill with color-coded indicator -->
                            <div class="absolute top-5 right-5">
                                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-bold {{ $badgeClass }} backdrop-blur-sm transition-all duration-300 shadow-lg">
                                    {{ $badgeText }}
                                </span>
                            </div>
                        </div>

                        <!-- Card Body: High-contrast readable text with proper spacing -->
                        <div class="relative p-7 z-10">
                            <div class="mb-6">
                                <!-- Title: Bright gray with hover effect -->
                                <h3 class="text-xl font-bold text-gray-100 dark:text-gray-100 mb-3 line-clamp-2 transition-colors duration-300 group-hover:text-pink-300 dark:group-hover:text-pink-300">
                                    {{ $election->title }}
                                </h3>
                                <!-- Description: Readable secondary text -->
                                <p class="text-sm leading-relaxed text-gray-400 dark:text-gray-400 line-clamp-3 transition-colors duration-300">
                                    {{ $election->description }}
                                </p>
                            </div>

                            <!-- Stats Section: Accent colors that pop against dark background -->
                            <div class="grid grid-cols-2 gap-6 mb-7 py-6 border-y border-white/10 dark:border-purple-500/20 transition-colors duration-300">
                                <div class="text-center">
                                    <!-- Candidates count: Bright pink accent -->
                                    <div class="text-3xl font-bold text-pink-400 dark:text-pink-400 transition-colors duration-300">
                                        {{ $election->candidates->count() }}
                                    </div>
                                    <!-- Label: Muted secondary text -->
                                    <div class="text-xs text-gray-400 dark:text-gray-400 mt-2 font-semibold uppercase tracking-wide transition-colors duration-300">
                                        <i class="fas fa-users mr-1.5 text-pink-400/70"></i>Candidates
                                    </div>
                                </div>
                                <div class="text-center">
                                    <!-- Votes count: Purple accent -->
                                    <div class="text-3xl font-bold text-purple-400 dark:text-purple-400 transition-colors duration-300">
                                        {{ $election->votes_count }}
                                    </div>
                                    <!-- Label: Muted secondary text -->
                                    <div class="text-xs text-gray-400 dark:text-gray-400 mt-2 font-semibold uppercase tracking-wide transition-colors duration-300">
                                        <i class="fas fa-check-circle mr-1.5 text-purple-400/70"></i>Votes Cast
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons: Cohesive gradients with hover polish -->
                            <div class="flex gap-3">
                                <!-- View Button: Indigo-to-purple gradient, matches theme -->
                                <a href="{{ route('elections.show', $election) }}" 
                                   class="flex-1 text-center bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white px-4 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl hover:shadow-purple-500/30 transform hover:scale-105 transition-all text-sm duration-300">
                                    <i class="fas fa-eye mr-2"></i>View
                                </a>
                                @if(auth()->user()->role === 'admin')
                                    <!-- Edit Button: Brand gradient with soft glow -->
                                    <a href="{{ route('elections.edit', $election) }}" 
                                       class="flex-1 text-center bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-4 py-3 rounded-lg font-semibold shadow-lg hover:shadow-xl hover:shadow-pink-500/30 transform hover:scale-105 transition-all text-sm duration-300">
                                        <i class="fas fa-edit mr-2"></i>Edit
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination Container: Dark glassmorphism -->
            <div class="relative bg-gradient-to-br from-[#1a1037]/70 via-[#2b145a]/70 to-[#0f172a]/70 dark:bg-gradient-to-br dark:from-[#1a1037]/70 dark:via-[#2b145a]/70 dark:to-[#0f172a]/70 backdrop-blur-md rounded-xl shadow-2xl dark:shadow-purple-900/30 p-6 transition-colors duration-300 border border-white/10 dark:border-purple-500/20 ring-1 ring-white/5">
                <div class="absolute inset-0 bg-gradient-to-br from-pink-700/5 via-purple-700/5 to-transparent pointer-events-none rounded-xl"></div>
                <div class="relative z-10">
                    {{ $elections->links() }}
                </div>
            </div>
        @else
            <!-- Empty State: Dark glassmorphism premium card -->
            <div class="relative bg-gradient-to-br from-[#1a1037]/70 via-[#2b145a]/70 to-[#0f172a]/70 dark:bg-gradient-to-br dark:from-[#1a1037]/70 dark:via-[#2b145a]/70 dark:to-[#0f172a]/70 backdrop-blur-md rounded-2xl shadow-2xl dark:shadow-purple-900/30 p-12 text-center transition-colors duration-300 border border-white/10 dark:border-purple-500/20 ring-1 ring-white/5">
                <div class="absolute inset-0 bg-gradient-to-br from-pink-700/5 via-purple-700/5 to-transparent pointer-events-none rounded-2xl"></div>
                <div class="relative z-10">
                    <!-- Icon background: Subtle gradient in both modes -->
                    <div class="w-24 h-24 bg-gradient-to-br from-pink-700/20 to-purple-700/20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <!-- Icon: Pink accent -->
                        <i class="fas fa-vote-yea text-5xl text-pink-400"></i>
                    </div>
                    <!-- Heading: High-contrast text -->
                    <h3 class="text-2xl font-bold text-gray-100 mb-3">No Elections Found</h3>
                    <!-- Description: Readable secondary text -->
                    <p class="text-gray-400 mb-8 max-w-md mx-auto">There are currently no elections available. Create one to get started.</p>
                    <!-- Create Button: Premium pink-to-purple gradient -->
                    <a href="{{ route('elections.create') }}" 
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-pink-600 to-purple-600 hover:from-pink-700 hover:to-purple-700 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl hover:shadow-pink-500/30 transform hover:scale-105 transition-all duration-300">
                        <i class="fas fa-plus-circle mr-2"></i>
                        Create Your First Election
                    </a>
                </div>
            </div>
    @endif
</div>
@endsection
