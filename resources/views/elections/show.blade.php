@extends('layouts.app')

@section('content')
<!-- Page Header -->
<div class="mb-8">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white">
                <i class="fas fa-eye text-purple-600 mr-2"></i>{{ $election->title }}
            </h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Review election details and cast your vote</p>
        </div>
        <a href="{{ route('elections.index') }}" class="inline-flex items-center px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition-all">
            <i class="fas fa-arrow-left mr-2"></i>Back to Elections
        </a>
    </div>
</div>

<div>
            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-4 rounded-xl border border-green-200 dark:border-green-700 bg-green-50 dark:bg-green-900/20 text-green-800 dark:text-green-300 px-4 py-3 flex items-center gap-3 shadow-md dark:shadow-none" role="alert">
                    <i class="fas fa-check-circle text-green-600 dark:text-green-400"></i>
                    <span class="block sm:inline font-medium">{{ session('success') }}</span>
                </div>
            @endif
            
            <!-- Vote Status -->
            @if($hasVoted)
                <div class="mb-4 rounded-xl border border-blue-200 dark:border-blue-700 bg-blue-50 dark:bg-blue-900/20 text-blue-800 dark:text-blue-300 px-4 py-3 flex items-center gap-3 shadow-md dark:shadow-none" role="alert">
                    <i class="fas fa-check-circle text-blue-600 dark:text-blue-400"></i>
                    <span class="block sm:inline font-medium">You have already voted in this election. Thank you for participating!</span>
                </div>
            @endif

            <!-- Upcoming Status -->
            @if($election->isUpcoming())
                <div class="mb-4 rounded-xl border border-amber-300 dark:border-amber-700 bg-amber-50 dark:bg-amber-900/30 text-amber-800 dark:text-amber-200 px-4 py-3 flex items-center gap-3 shadow-md dark:shadow-none" role="alert">
                    <i class="fas fa-clock text-amber-500 dark:text-amber-400"></i>
                    <span class="block sm:inline font-medium">This election hasn't started yet. Voting will open on <strong>{{ $election->start_date->format('M d, Y \a\t H:i') }}</strong></span>
                </div>
            @endif

            <!-- Ended Status -->
            @if($election->hasEnded())
                <div class="mb-4 rounded-xl border border-red-300 dark:border-red-700 bg-red-50 dark:bg-red-900/20 text-red-800 dark:text-red-300 px-4 py-3 flex items-center gap-3 shadow-md dark:shadow-none" role="alert">
                    <i class="fas fa-times-circle text-red-600 dark:text-red-400"></i>
                    <span class="block sm:inline font-medium">This election has ended. Voting closed on <strong>{{ $election->end_date->format('M d, Y \a\t H:i') }}</strong></span>
                </div>
            @endif
            <!-- Voter Instructions & Information Section (for voters only) -->
            @if(auth()->check() && auth()->user()->role === 'voter')
                <!-- Election Overview -->
                <div class="bg-white dark:bg-gray-800 border border-indigo-200 dark:border-indigo-700 rounded-xl p-6 mb-6 shadow-md dark:shadow-none">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <i class="fas fa-scroll text-3xl text-indigo-600 dark:text-indigo-300"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-gray-900 dark:text-gray-100 font-semibold text-lg flex items-center gap-2 mb-3">
                                <i class="fas fa-lightbulb text-indigo-600 dark:text-indigo-300"></i>About This Election
                            </h3>
                            <div class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed space-y-2">
                                <p>This is an important opportunity to participate in the democratic process. Please take time to review all candidates and their party affiliations before making your decision. Your participation helps ensure fair representation.</p>
                                <p class="text-xs text-gray-600 dark:text-gray-400 italic">Voting is a civic duty and a right. Every vote counts toward the final outcome.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Voting Instructions -->
                <div class="bg-white dark:bg-gray-800 border-l-4 border-blue-600 dark:border-blue-400 border border-blue-200 dark:border-blue-700 rounded-xl p-6 mb-6 shadow-md dark:shadow-none">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-3xl text-blue-600 dark:text-blue-300"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-gray-900 dark:text-gray-100 font-semibold text-lg flex items-center gap-2 mb-3">
                                <i class="fas fa-hand-point-right text-blue-600 dark:text-blue-300"></i>How to Vote
                            </h3>
                            <div class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed space-y-3">
                                <p class="flex items-start gap-3">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-indigo-600 dark:bg-indigo-500 text-white font-bold text-xs flex-shrink-0 border-2 border-indigo-200 dark:border-indigo-400">1</span>
                                    <span><strong class="text-gray-900 dark:text-gray-100">Review the candidates</strong> - Scroll down to see all candidates and their party affiliations.</span>
                                </p>
                                <p class="flex items-start gap-3">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-indigo-600 dark:bg-indigo-500 text-white font-bold text-xs flex-shrink-0 border-2 border-indigo-200 dark:border-indigo-400">2</span>
                                    <span><strong class="text-gray-900 dark:text-gray-100">Choose your candidate</strong> - Click the "Cast Vote" button on your preferred candidate's card.</span>
                                </p>
                                <p class="flex items-start gap-3">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-indigo-600 dark:bg-indigo-500 text-white font-bold text-xs flex-shrink-0 border-2 border-indigo-200 dark:border-indigo-400">3</span>
                                    <span><strong class="text-gray-900 dark:text-gray-100">Confirm your choice</strong> - You'll be asked to confirm your vote. This action cannot be undone.</span>
                                </p>
                                <p class="flex items-start gap-3">
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-indigo-600 dark:bg-indigo-500 text-white font-bold text-xs flex-shrink-0 border-2 border-indigo-200 dark:border-indigo-400">4</span>
                                    <span><strong class="text-gray-900 dark:text-gray-100">One vote only</strong> - You can only vote once per election. Choose carefully!</span>
                                </p>
                            </div>
                            <div class="mt-4 p-4 rounded-lg border border-amber-300 dark:border-amber-700 bg-amber-50 dark:bg-amber-900/30 text-amber-800 dark:text-amber-200">
                                <p class="text-xs flex items-start gap-2 leading-relaxed">
                                    <i class="fas fa-exclamation-triangle flex-shrink-0 mt-0.5"></i>
                                    <span><strong>Important:</strong> Your vote is anonymous and cannot be changed once submitted. Make sure you've made your final decision before clicking "Cast Vote".</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Voting Guidelines -->
                <div class="bg-white dark:bg-gray-800 border border-green-200 dark:border-green-700 rounded-xl p-6 mb-6 shadow-md dark:shadow-none">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-double text-3xl text-green-600 dark:text-green-300"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="text-gray-900 dark:text-gray-100 font-semibold text-lg flex items-center gap-2 mb-4">
                                <i class="fas fa-star text-green-600 dark:text-green-300"></i>Voting Guidelines
                            </h3>
                            <div class="text-sm leading-relaxed space-y-3">
                                <!-- Privacy Protection Card -->
                                <div class="flex items-start gap-3 p-4 rounded-lg bg-teal-50 dark:bg-teal-900/25 border border-teal-200 dark:border-teal-700 shadow-sm">
                                    <i class="fas fa-shield-alt text-lg text-teal-700 dark:text-teal-400 mt-0.5 flex-shrink-0"></i>
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-slate-900 dark:text-slate-100 mb-1">Privacy Protection</h4>
                                        <p class="text-slate-700 dark:text-slate-300 text-sm leading-relaxed">Your voting choice is kept completely confidential. The system does not link votes to individual voter identities.</p>
                                    </div>
                                </div>
                                
                                <!-- No Revoting Card -->
                                <div class="flex items-start gap-3 p-4 rounded-xl shadow-sm mb-3 border border-gray-700/20" style="background-color: #ffe6e6;">
                                    <i class="text-lg mt-0.5 flex-shrink-0 fas fa-ban" style="color: #b91c1c;"></i>
                                    <div class="flex-1">
                                        <h4 class="font-semibold mb-1 text-sm" style="color: #991b1b;">No Revoting</h4>
                                        <p class="text-sm leading-relaxed" style="color: #450a0a;">Once you submit your vote, you cannot change it. You cannot vote again in this election.</p>
                                    </div>
                                </div>
                                
                                <!-- Secure System Card -->
                                <div class="flex items-start gap-3 p-4 rounded-xl shadow-sm mb-3 border border-gray-700/20" style="background-color: #e6f0ff;">
                                    <i class="text-lg mt-0.5 flex-shrink-0 fas fa-lock" style="color: #2563eb;"></i>
                                    <div class="flex-1">
                                        <h4 class="font-semibold mb-1 text-sm" style="color: #1e3a8a;">Secure System</h4>
                                        <p class="text-sm leading-relaxed" style="color: #0f172a;">All votes are securely stored and counted using transparent methods.</p>
                                    </div>
                                </div>
                                
                                <!-- Time Limit Card -->
                                <div class="flex items-start gap-3 p-4 rounded-lg bg-amber-50 dark:bg-amber-900/25 border border-amber-200 dark:border-amber-700 shadow-sm">
                                    <i class="fas fa-hourglass-end text-lg text-amber-700 dark:text-amber-400 mt-0.5 flex-shrink-0"></i>
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-slate-900 dark:text-slate-100 mb-1">Time Limit</h4>
                                        <p class="text-slate-700 dark:text-slate-300 text-sm leading-relaxed">You must vote before the election end date. Plan ahead and don't wait until the last moment!</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Election Details -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6 border border-gray-200 dark:border-gray-700">
                <div class="mb-4">
                    <p class="text-gray-600 dark:text-gray-300">{{ $election->description }}</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <span class="text-sm text-gray-600 dark:text-gray-400 font-medium">Status:</span>
                        <p class="text-lg font-semibold mt-1">
                            @php
                                $displayStatus = $election->getDisplayStatus();
                                $statusClass = match($displayStatus) {
                                    'Upcoming' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                    'Active' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                    default => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'
                                };
                                $statusText = match($displayStatus) {
                                    'Upcoming' => '⏰ Upcoming',
                                    'Active' => '🟢 Active',
                                    default => '🔴 Closed'
                                };
                            @endphp
                            <span class="px-3 py-1 rounded-lg text-sm font-semibold {{ $statusClass }}">
                                {{ $statusText }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <span class="text-sm text-gray-600 dark:text-gray-400 font-medium">Start Date:</span>
                        <p class="text-lg font-semibold text-gray-900 dark:text-gray-100 mt-1">{{ $election->start_date->format('M d, Y H:i') }}</p>
                    </div>
                    <div>
                        <span class="text-sm text-gray-600 dark:text-gray-400 font-medium">End Date:</span>
                        <p class="text-lg font-semibold text-gray-900 dark:text-gray-100 mt-1">{{ $election->end_date->format('M d, Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Candidates -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200 dark:border-gray-700">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-2">
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                        <i class="fas fa-users text-purple-600 dark:text-purple-400 mr-2"></i>Candidates
                    </h3>
                    <p class="text-sm text-gray-600 dark:text-gray-300 font-medium">
                        <i class="fas fa-chart-bar mr-1"></i>Total Votes: <span class="font-bold text-gray-900 dark:text-gray-100">{{ $election->votes_count }}</span>
                    </p>
                </div>

                @if($election->candidates->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($election->candidates as $candidate)
                            @php
                                $voteCount = $candidate->votes->count();
                                $percentage = $election->votes_count > 0 ? round(($voteCount / $election->votes_count) * 100, 1) : 0;
                            @endphp
                            <div class="border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 rounded-lg p-6 flex flex-col hover:shadow-lg hover:shadow-purple-500/20 transition-all duration-300 h-full">
                                @if($candidate->photo)
                                    <div class="relative w-full mb-4 rounded-xl overflow-hidden bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 shadow-md group" style="height: 220px;">
                                        <img src="{{ asset('storage/' . $candidate->photo) }}" 
                                             alt="{{ $candidate->name }}" 
                                             class="w-full h-full object-contain transition-transform duration-300 group-hover:scale-105" 
                                             style="max-height: 220px;">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                    </div>
                                @else
                                    <div class="w-full bg-gradient-to-br from-gray-200 to-gray-300 dark:from-gray-700 dark:to-gray-800 rounded-xl mb-4 flex items-center justify-center text-gray-500 dark:text-gray-400 shadow-md border-2 border-dashed border-gray-300 dark:border-gray-600" style="height: 220px;">
                                        <div class="text-center">
                                            <div class="w-20 h-20 mx-auto mb-3 rounded-full bg-white dark:bg-gray-900 flex items-center justify-center shadow-inner">
                                                <i class="fas fa-user-circle text-5xl text-gray-400 dark:text-gray-500"></i>
                                            </div>
                                            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">No Photo Available</p>
                                        </div>
                                    </div>
                                @endif
                                
                                <h4 class="text-lg font-bold text-gray-900 dark:text-gray-100">{{ $candidate->name }}</h4>
                                @if($candidate->party)
                                    <p class="text-sm text-gray-600 dark:text-gray-400 font-medium">
                                        <i class="fas fa-flag mr-1"></i>{{ $candidate->party }}
                                    </p>
                                @endif
                                
                                <!-- Vote Results -->
                                <div class="mt-4 flex-1">
                                    <div class="mb-2 flex justify-between items-center">
                                        <span class="text-sm text-gray-600 dark:text-gray-300 font-medium">
                                            <i class="fas fa-chart-bar mr-1"></i>Votes: <span class="font-bold text-gray-900 dark:text-gray-100">{{ $voteCount }}</span>
                                        </span>
                                        <span class="text-sm font-bold text-purple-600 dark:text-purple-400">{{ $percentage }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-4">
                                        <div class="bg-gradient-to-r from-purple-600 to-pink-600 h-4 rounded-full transition-all duration-300 shadow-sm" style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>

                                <!-- Vote Button -->
                                @if(auth()->check() && auth()->user()->role === 'voter')
                                    @if($election->isUpcoming())
                                        <button disabled class="w-full bg-yellow-400 text-white px-4 py-2 rounded-lg cursor-not-allowed mt-4">
                                            <i class="fas fa-clock mr-2"></i>Voting Not Started
                                        </button>
                                    @elseif($election->hasEnded())
                                        <button disabled class="w-full bg-red-400 text-white px-4 py-2 rounded-lg cursor-not-allowed mt-4">
                                            <i class="fas fa-times-circle mr-2"></i>Voting Ended
                                        </button>
                                    @elseif($hasVoted)
                                        <button disabled class="w-full bg-gray-400 text-white px-4 py-2 rounded-lg cursor-not-allowed mt-4">
                                            <i class="fas fa-check mr-2"></i>Already Voted
                                        </button>
                                    @elseif($election->isActive())
                                        <form method="POST" action="{{ route('vote.cast') }}" class="mt-4 vote-form">
                                            @csrf
                                            <input type="hidden" name="election_id" value="{{ $election->id }}">
                                            <input type="hidden" name="candidate_id" value="{{ $candidate->id }}">
                                            <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white px-4 py-2 rounded-lg hover:shadow-lg transition-all vote-btn" data-candidate="{{ $candidate->id }}">
                                                <i class="fas fa-vote-yea mr-2"></i>Cast Vote
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-users text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
                        <p class="text-gray-500 dark:text-gray-400 text-lg">No candidates available for this election</p>
                    </div>
                @endif
            </div>

            <!-- Admin Section -->
            @if(auth()->user()->role === 'admin')
                <div class="mt-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4">
                        <i class="fas fa-tools text-purple-600 dark:text-purple-400 mr-2"></i>Admin Tools
                    </h3>
                    
                    <form action="{{ route('elections.addCandidate', $election) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <h4 class="font-semibold text-gray-800 dark:text-gray-200">Add Candidate</h4>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-800 dark:text-gray-200 mb-2">Candidate Name</label>
                            <input type="text" name="name" required placeholder="Enter candidate name" class="w-full p-2 border rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 border-gray-300 dark:border-gray-700 focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:focus:ring-indigo-800 placeholder-gray-400 dark:placeholder-gray-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-800 dark:text-gray-200 mb-2">Party</label>
                            <input type="text" name="party" placeholder="Enter party name (optional)" class="w-full p-2 border rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 border-gray-300 dark:border-gray-700 focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:focus:ring-indigo-800 placeholder-gray-400 dark:placeholder-gray-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-800 dark:text-gray-200 mb-2">Photo</label>
                            <input type="file" name="photo" accept="image/*" class="w-full p-2 border rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 border-gray-300 dark:border-gray-700 focus:border-indigo-500 focus:ring focus:ring-indigo-200 dark:focus:ring-indigo-800">
                        </div>
                        
                        <button type="submit" class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-6 py-2 rounded-lg hover:shadow-lg transition-all font-medium">
                            <i class="fas fa-plus-circle mr-2"></i>Add Candidate
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <!-- Custom Confirmation Modal -->
    <div id="voteConfirmModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity" id="modalBackdrop"></div>
        
        <!-- Modal Content -->
        <div class="relative bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full transform transition-all scale-95 opacity-0" id="modalContent">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-t-2xl px-6 py-4">
                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fas fa-vote-yea"></i>
                    Confirm Your Vote
                </h3>
            </div>
            
            <!-- Modal Body -->
            <div class="px-6 py-6">
                <div class="flex items-start gap-4 mb-6">
                    <div class="flex-shrink-0 w-12 h-12 rounded-full bg-purple-100 dark:bg-purple-900/30 flex items-center justify-center">
                        <i class="fas fa-question-circle text-2xl text-purple-600 dark:text-purple-400"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-gray-700 dark:text-gray-300 text-base leading-relaxed" id="modalMessage">
                            Are you sure you want to vote for <span class="font-bold text-gray-900 dark:text-white" id="candidateNameSpan"></span>?
                        </p>
                        <p class="text-sm text-red-600 dark:text-red-400 mt-2 font-medium">
                            <i class="fas fa-exclamation-triangle mr-1"></i>This action cannot be undone.
                        </p>
                    </div>
                </div>
                
                <!-- Modal Actions -->
                <div class="flex gap-3 justify-end">
                    <button type="button" id="cancelVoteBtn" class="px-5 py-2.5 rounded-lg border-2 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 font-semibold hover:bg-gray-100 dark:hover:bg-gray-700 transition-all">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                    <button type="button" id="confirmVoteBtn" class="px-5 py-2.5 rounded-lg bg-gradient-to-r from-green-600 to-green-700 text-white font-semibold hover:shadow-lg hover:from-green-700 hover:to-green-800 transition-all">
                        <i class="fas fa-check mr-2"></i>Confirm Vote
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Modal Management
        const modal = document.getElementById('voteConfirmModal');
        const modalContent = document.getElementById('modalContent');
        const modalBackdrop = document.getElementById('modalBackdrop');
        const cancelBtn = document.getElementById('cancelVoteBtn');
        const confirmBtn = document.getElementById('confirmVoteBtn');
        const candidateNameSpan = document.getElementById('candidateNameSpan');
        
        let currentForm = null;
        
        function showModal(candidateName, form) {
            currentForm = form;
            candidateNameSpan.textContent = candidateName;
            
            // Show modal with animation
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            // Trigger animation
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10);
        }
        
        function hideModal() {
            // Animate out
            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');
            
            // Hide after animation
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                currentForm = null;
            }, 200);
        }
        
        // Close modal on backdrop click
        modalBackdrop.addEventListener('click', hideModal);
        
        // Close modal on cancel button
        cancelBtn.addEventListener('click', hideModal);
        
        // Close modal on ESC key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                hideModal();
            }
        });
        
        // Confirm vote
        confirmBtn.addEventListener('click', function() {
            if (!currentForm) return;
            
            hideModal();
            
            const btn = currentForm.querySelector('.vote-btn');
            
            // Disable button
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Submitting...';
            
            // Submit form via fetch
            fetch(currentForm.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    election_id: currentForm.querySelector('input[name="election_id"]').value,
                    candidate_id: currentForm.querySelector('input[name="candidate_id"]').value
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload page to show updated results
                    window.location.reload();
                } else if (data.error) {
                    alert(data.error);
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-vote-yea mr-2"></i>Cast Vote';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please try again.');
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-vote-yea mr-2"></i>Cast Vote';
            });
        });

        // Handle vote submission
        document.querySelectorAll('.vote-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const candidateName = this.closest('.border').querySelector('h4').textContent;
                
                // Show custom modal instead of browser confirm
                showModal(candidateName, this);
            });
        });
    </script>
</div>
@endsection
