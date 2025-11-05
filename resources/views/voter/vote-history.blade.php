@extends('layouts.app')

@section('header')
<h1 class="text-2xl font-bold text-white">Vote History</h1>
@endsection

@section('content')
<div class="space-y-8">
    <!-- Description -->
    <div class="mb-6">
        <p class="text-gray-600 dark:text-gray-400">Review your voting participation and records</p>
    </div>

    <!-- Filters -->
            <div class="mb-6 flex flex-col md:flex-row gap-3">
                <input 
                    type="text" 
                    id="searchInput" 
                    placeholder="Search elections..." 
                    class="flex-1 px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                />
                <select 
                    id="statusFilter" 
                    class="px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                    <option value="">All Statuses</option>
                    <option value="Active">Active</option>
                    <option value="Closed">Closed</option>
                    <option value="Upcoming">Upcoming</option>
                </select>
                <button 
                    onclick="sortByDate()" 
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 flex items-center gap-2"
                >
                    <i class="fas fa-sort"></i>
                    <span>Sort</span>
                </button>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm mb-1">Total Votes</p>
                            <h3 id="totalVotesCount" class="text-3xl font-bold text-gray-900 dark:text-white">0</h3>
                        </div>
                        <i class="fas fa-check-circle text-3xl text-green-500"></i>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm mb-1">Elections Voted</p>
                            <h3 id="electionsCount" class="text-3xl font-bold text-gray-900 dark:text-white">0</h3>
                        </div>
                        <i class="fas fa-ballot-check text-3xl text-blue-500"></i>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-md border border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 dark:text-gray-400 text-sm mb-1">Last Vote</p>
                            <h3 id="lastVoteDate" class="text-lg font-bold text-gray-900 dark:text-white">--</h3>
                        </div>
                        <i class="fas fa-calendar text-3xl text-purple-500"></i>
                    </div>
                </div>
            </div>

            <!-- Vote History Table -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">Vote Records</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Election</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Candidate Voted</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Party</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Voted Date</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Status</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-white">Result</th>
                            </tr>
                        </thead>
                        <tbody id="voteHistoryBody">
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <p class="text-gray-500 dark:text-gray-400 animate-pulse">Loading vote history...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                <div id="emptyState" class="hidden text-center py-12 px-6">
                    <i class="fas fa-inbox text-4xl text-gray-400 mb-4"></i>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No Votes Found</h3>
                    <p class="text-gray-600 dark:text-gray-400">You haven't voted in any elections yet.</p>
                </div>
        </div>
    </div>
</div>

<script>
    let voteHistoryData = [];
    let sortDirection = 'desc';

    // Load vote history on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadVoteHistory();

        // Add event listeners for filtering
        document.getElementById('searchInput').addEventListener('keyup', filterTable);
        document.getElementById('statusFilter').addEventListener('change', filterTable);
    });

    function loadVoteHistory() {
        fetch('/api/vote-history')
            .then(response => response.json())
            .then(data => {
                voteHistoryData = data;
                populateTable(data);
                updateStats(data);
            })
            .catch(error => {
                console.error('Error loading vote history:', error);
                showEmptyState();
            });
    }

    function populateTable(votes) {
        const tbody = document.getElementById('voteHistoryBody');
        const emptyState = document.getElementById('emptyState');

        if (votes.length === 0) {
            tbody.innerHTML = '';
            emptyState.classList.remove('hidden');
            return;
        }

        emptyState.classList.add('hidden');
        tbody.innerHTML = '';

        votes.forEach((vote, index) => {
            const row = document.createElement('tr');
            row.className = index % 2 === 0 
                ? 'border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors' 
                : 'border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors';

            const statusClass = vote.status === 'Active' 
                ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200'
                : vote.status === 'Closed'
                ? 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200'
                : 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200';

            const resultText = vote.status === 'Closed' 
                ? '<span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">✓ Counted</span>'
                : '<span class="text-gray-600 dark:text-gray-400 text-sm">--</span>';

            row.innerHTML = `
                <td class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">
                    ${vote.election_name}
                </td>
                <td class="px-6 py-4 text-sm font-semibold text-gray-900 dark:text-white">
                    ${vote.candidate_name}
                </td>
                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                    ${vote.candidate_party}
                </td>
                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                    ${new Date(vote.voted_at).toLocaleDateString('en-US', { 
                        year: 'numeric', 
                        month: 'short', 
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    })}
                </td>
                <td class="px-6 py-4 text-sm">
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold ${statusClass}">
                        ${vote.status}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm">
                    ${resultText}
                </td>
            `;
            tbody.appendChild(row);
        });
    }

    function updateStats(votes) {
        // Total votes
        document.getElementById('totalVotesCount').textContent = votes.length;

        // Unique elections
        const uniqueElections = new Set(votes.map(v => v.election_id)).size;
        document.getElementById('electionsCount').textContent = uniqueElections;

        // Last vote date
        if (votes.length > 0) {
            const lastVote = new Date(votes[0].voted_at);
            document.getElementById('lastVoteDate').textContent = lastVote.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
        }
    }

    function filterTable() {
        const searchText = document.getElementById('searchInput').value.toLowerCase();
        const statusFilter = document.getElementById('statusFilter').value;

        const filteredData = voteHistoryData.filter(vote => {
            const matchesSearch = 
                vote.election_name.toLowerCase().includes(searchText) ||
                vote.candidate_name.toLowerCase().includes(searchText) ||
                vote.candidate_party.toLowerCase().includes(searchText);

            const matchesStatus = !statusFilter || vote.status === statusFilter;

            return matchesSearch && matchesStatus;
        });

        populateTable(filteredData);
    }

    function sortByDate() {
        sortDirection = sortDirection === 'desc' ? 'asc' : 'desc';
        const sorted = [...voteHistoryData].sort((a, b) => {
            const dateA = new Date(a.voted_at);
            const dateB = new Date(b.voted_at);
            return sortDirection === 'desc' ? dateB - dateA : dateA - dateB;
        });
        populateTable(sorted);
    }

    function showEmptyState() {
        const tbody = document.getElementById('voteHistoryBody');
        const emptyState = document.getElementById('emptyState');
        tbody.innerHTML = '';
        emptyState.classList.remove('hidden');
    }
</script>
@endsection
