@extends('layouts.app')

@section('header')
<h1 class="text-2xl font-bold text-white">Reported Issues</h1>
@endsection

@section('content')
<div class="space-y-6" x-data="reportsManager()">
    <!-- Toast Notification -->
    <div x-show="toast.show" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-2" x-transition:enter-end="opacity-100 transform translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed top-20 right-6 z-50 max-w-md">
        <div class="bg-white dark:bg-gray-800 border-l-4 rounded-lg shadow-2xl p-4 flex items-center gap-3" :class="{
            'border-green-500': toast.type === 'success',
            'border-blue-500': toast.type === 'info',
            'border-red-500': toast.type === 'error'
        }">
            <i class="text-2xl" :class="{
                'fas fa-check-circle text-green-500': toast.type === 'success',
                'fas fa-info-circle text-blue-500': toast.type === 'info',
                'fas fa-exclamation-circle text-red-500': toast.type === 'error'
            }"></i>
            <p class="text-gray-900 dark:text-white font-medium" x-text="toast.message"></p>
            <button @click="toast.show = false" class="ml-auto text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 rounded-xl p-4 flex items-center gap-3">
                <i class="fas fa-check-circle text-green-600 dark:text-green-400 text-lg"></i>
                <p class="text-green-800 dark:text-green-200">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Search and Filter Section -->
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-xl p-6">
            <form method="GET" action="{{ route('reports.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Search Bar -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('Search') }}</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email..." class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('Status') }}</label>
                        <select name="status" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">{{ __('All Status') }}</option>
                            <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>{{ __('Pending') }}</option>
                            <option value="Reviewed" {{ request('status') === 'Reviewed' ? 'selected' : '' }}>{{ __('Reviewed') }}</option>
                            <option value="Resolved" {{ request('status') === 'Resolved' ? 'selected' : '' }}>{{ __('Resolved') }}</option>
                        </select>
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('Category') }}</label>
                        <select name="category" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="">{{ __('All Categories') }}</option>
                            @foreach($categories as $category)
                                <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sort By -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('Sort By') }}</label>
                        <select name="sort_by" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option value="created_at" {{ request('sort_by') === 'created_at' ? 'selected' : '' }}>{{ __('Date (Newest)') }}</option>
                            <option value="status" {{ request('sort_by') === 'status' ? 'selected' : '' }}>{{ __('Status') }}</option>
                            <option value="name" {{ request('sort_by') === 'name' ? 'selected' : '' }}>{{ __('Voter Name') }}</option>
                        </select>
                    </div>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="px-6 py-2 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold rounded-lg hover:shadow-lg transition-all flex items-center gap-2">
                        <i class="fas fa-search"></i>{{ __('Search') }}
                    </button>
                    <a href="{{ route('reports.index') }}" class="px-6 py-2 bg-gray-500 dark:bg-gray-700 text-white font-semibold rounded-lg hover:bg-gray-600 dark:hover:bg-gray-600 transition-all flex items-center gap-2">
                        <i class="fas fa-redo"></i>{{ __('Reset') }}
                    </a>
                </div>
            </form>
        </div>

        <!-- Reports Table -->
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-xl overflow-hidden">
            @if($reports->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <!-- Table Header -->
                        <thead class="bg-gray-100 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-700">
                            <tr>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">{{ __('ID') }}</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">{{ __('Voter Name') }}</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">{{ __('Email') }}</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">{{ __('Category') }}</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">{{ __('Description') }}</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">{{ __('Status') }}</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900 dark:text-gray-100">{{ __('Date') }}</th>
                                <th class="px-6 py-4 text-center text-sm font-semibold text-gray-900 dark:text-gray-100">{{ __('Actions') }}</th>
                            </tr>
                        </thead>

                        <!-- Table Body -->
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($reports as $index => $report)
                                <tr data-report-id="{{ $report->id }}" class="{{ $index % 2 === 0 ? 'bg-white dark:bg-gray-800' : 'bg-gray-50 dark:bg-gray-900' }} hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                    <!-- ID -->
                                    <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100 font-medium">
                                        #{{ $report->id }}
                                    </td>

                                    <!-- Voter Name -->
                                    <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100 font-medium">
                                        {{ $report->name }}
                                        @if($report->user)
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $report->user->name }}</div>
                                        @endif
                                    </td>

                                    <!-- Email -->
                                    <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100">
                                        <a href="mailto:{{ $report->email }}" class="text-blue-600 dark:text-blue-400 hover:underline">{{ $report->email }}</a>
                                    </td>

                                    <!-- Category -->
                                    <td class="px-6 py-4 text-sm">
                                        <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-indigo-100 dark:bg-indigo-900 text-indigo-800 dark:text-indigo-200">
                                            {{ $report->category }}
                                        </span>
                                    </td>

                                    <!-- Description -->
                                    <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100 max-w-xs">
                                        <div class="truncate" title="{{ $report->description }}">{{ Str::limit($report->description, 50) }}</div>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-4 text-sm">
                                        @php
                                            $statusClass = match($report->status) {
                                                'Pending' => 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200',
                                                'Reviewed' => 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200',
                                                'Resolved' => 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200',
                                                default => 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200'
                                            };
                                            $statusIcon = match($report->status) {
                                                'Pending' => 'fa-hourglass-end',
                                                'Reviewed' => 'fa-eye',
                                                'Resolved' => 'fa-check-circle',
                                                default => 'fa-question-circle'
                                            };
                                        @endphp
                                        <span class="inline-flex items-center gap-2 px-3 py-1 text-xs font-semibold rounded-full status-badge {{ $statusClass }}">
                                            <i class="fas {{ $statusIcon }}"></i>{{ $report->status }}
                                        </span>
                                    </td>

                                    <!-- Date -->
                                    <td class="px-6 py-4 text-sm text-gray-900 dark:text-gray-100 whitespace-nowrap">
                                        <div class="text-sm">{{ $report->created_at->format('M d, Y') }}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ $report->created_at->format('H:i') }}</div>
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <!-- View Details Button -->
                                            <button @click="openViewModal({{ $report->id }})" class="inline-flex items-center gap-2 px-3 py-1.5 text-xs font-semibold rounded-lg bg-blue-600 hover:bg-blue-700 text-white transition-all" title="View Details">
                                                <i class="fas fa-eye"></i>
                                                <span class="hidden sm:inline">View</span>
                                            </button>

                                            <!-- Status Button -->
                                            <button @click="openStatusModal({{ $report->id }}, '{{ $report->status }}')" class="inline-flex items-center gap-2 px-3 py-1.5 text-xs font-semibold rounded-lg bg-purple-600 hover:bg-purple-700 text-white transition-all" title="Update Status">
                                                <i class="fas fa-edit"></i>
                                                <span class="hidden sm:inline">Status</span>
                                            </button>

                                            <!-- Delete Button -->
                                            <button @click="openDeleteModal({{ $report->id }}, '{{ $report->name }}')" class="inline-flex items-center gap-2 px-3 py-1.5 text-xs font-semibold rounded-lg bg-red-600 hover:bg-red-700 text-white transition-all" title="Delete">
                                                <i class="fas fa-trash-alt"></i>
                                                <span class="hidden sm:inline">Delete</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900">
                    {{ $reports->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="px-6 py-12 text-center">
                    <div class="w-24 h-24 bg-gradient-to-br from-purple-100 to-pink-100 dark:from-purple-900 dark:to-pink-900 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-inbox text-5xl text-purple-600 dark:text-purple-400"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ __('No Reports Found') }}</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-6">{{ __('There are no problem reports matching your criteria.') }}</p>
                    <a href="{{ route('reports.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all">
                        <i class="fas fa-redo mr-2"></i>
                        {{ __('View All Reports') }}
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- View Details Modal -->
    <div x-show="viewModal.show" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <!-- Backdrop -->
        <div @click="viewModal.show = false" class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity"></div>
        
        <!-- Modal Content -->
        <div x-show="viewModal.show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 transform scale-100" x-transition:leave-end="opacity-0 transform scale-95" class="relative bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <!-- Header -->
            <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-t-2xl px-6 py-4 flex items-center justify-between">
                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fas fa-file-alt"></i>
                    Report Details
                </h3>
                <button @click="viewModal.show = false" class="text-white hover:bg-white/20 w-8 h-8 rounded-full transition-all flex items-center justify-center">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <!-- Body -->
            <div class="p-6 space-y-4" x-show="viewModal.loading">
                <div class="flex items-center justify-center py-12">
                    <i class="fas fa-spinner fa-spin text-4xl text-purple-600"></i>
                </div>
            </div>
            
            <div class="p-6 space-y-4" x-show="!viewModal.loading && viewModal.data">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Report ID</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white" x-text="'#' + (viewModal.data?.id || '')"></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Status</p>
                        <p class="text-lg font-semibold" :class="{
                            'text-yellow-600': viewModal.data?.status === 'Pending',
                            'text-blue-600': viewModal.data?.status === 'Reviewed',
                            'text-green-600': viewModal.data?.status === 'Resolved'
                        }" x-text="viewModal.data?.status || ''"></p>
                    </div>
                </div>
                
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 font-medium mb-1">Voter Name</p>
                    <p class="text-base text-gray-900 dark:text-white" x-text="viewModal.data?.name || ''"></p>
                </div>
                
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 font-medium mb-1">Email</p>
                    <p class="text-base text-gray-900 dark:text-white" x-text="viewModal.data?.email || ''"></p>
                </div>
                
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 font-medium mb-1">Category</p>
                    <span class="inline-block px-3 py-1 text-sm font-semibold rounded-full bg-indigo-100 dark:bg-indigo-900 text-indigo-800 dark:text-indigo-200" x-text="viewModal.data?.category || ''"></span>
                </div>
                
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 font-medium mb-1">Description</p>
                    <p class="text-base text-gray-900 dark:text-white whitespace-pre-wrap" x-text="viewModal.data?.description || ''"></p>
                </div>
                
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 font-medium mb-1">Submitted On</p>
                    <p class="text-base text-gray-900 dark:text-white" x-text="viewModal.data?.created_at || ''"></p>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                <button @click="viewModal.show = false" class="px-5 py-2.5 rounded-lg bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-semibold hover:bg-gray-300 dark:hover:bg-gray-600 transition-all">
                    Close
                </button>
            </div>
        </div>
    </div>

    <!-- Status Update Modal -->
    <div x-show="statusModal.show" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div @click="statusModal.show = false" class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
        
        <div x-show="statusModal.show" x-transition class="relative bg-white dark:bg-gray-800 rounded-2xl shadow-2xl max-w-md w-full">
            <div class="bg-gradient-to-r from-purple-600 to-pink-600 rounded-t-2xl px-6 py-4">
                <h3 class="text-xl font-bold text-white flex items-center gap-2">
                    <i class="fas fa-edit"></i>
                    Update Status
                </h3>
            </div>
            
            <div class="p-6">
                <p class="text-gray-700 dark:text-gray-300 mb-4">Select the new status for this report:</p>
                
                <div class="space-y-2">
                    <button @click="statusModal.selectedStatus = 'Pending'" :class="statusModal.selectedStatus === 'Pending' ? 'ring-2 ring-yellow-500' : ''" class="w-full text-left px-4 py-3 rounded-lg bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-200 hover:bg-yellow-200 dark:hover:bg-yellow-900 transition-all flex items-center gap-2 font-semibold">
                        <i class="fas fa-hourglass-end"></i>
                        Pending
                    </button>
                    <button @click="statusModal.selectedStatus = 'Reviewed'" :class="statusModal.selectedStatus === 'Reviewed' ? 'ring-2 ring-blue-500' : ''" class="w-full text-left px-4 py-3 rounded-lg bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-200 hover:bg-blue-200 dark:hover:bg-blue-900 transition-all flex items-center gap-2 font-semibold">
                        <i class="fas fa-eye"></i>
                        Reviewed
                    </button>
                    <button @click="statusModal.selectedStatus = 'Resolved'" :class="statusModal.selectedStatus === 'Resolved' ? 'ring-2 ring-green-500' : ''" class="w-full text-left px-4 py-3 rounded-lg bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200 hover:bg-green-200 dark:hover:bg-green-900 transition-all flex items-center gap-2 font-semibold">
                        <i class="fas fa-check-circle"></i>
                        Resolved
                    </button>
                </div>
            </div>
            
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex gap-3 justify-end">
                <button @click="statusModal.show = false" class="px-5 py-2.5 rounded-lg bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-semibold hover:bg-gray-300 dark:hover:bg-gray-600 transition-all">
                    Cancel
                </button>
                <button @click="updateStatus()" :disabled="statusModal.loading" class="px-5 py-2.5 rounded-lg bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold hover:shadow-lg transition-all disabled:opacity-50">
                    <span x-show="!statusModal.loading">Update Status</span>
                    <span x-show="statusModal.loading"><i class="fas fa-spinner fa-spin mr-2"></i>Updating...</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function reportsManager() {
    return {
        toast: {
            show: false,
            type: 'success', // success, info, error
            message: ''
        },
        viewModal: {
            show: false,
            loading: false,
            data: null
        },
        statusModal: {
            show: false,
            loading: false,
            reportId: null,
            selectedStatus: null
        },
        
        showToast(type, message) {
            this.toast = { show: true, type, message };
            setTimeout(() => {
                this.toast.show = false;
            }, 5000);
        },
        
        async openViewModal(reportId) {
            console.log('Opening view modal for report:', reportId);
            this.viewModal.show = true;
            this.viewModal.loading = true;
            this.viewModal.data = null;
            
            try {
                const response = await fetch(`/admin/reports/${reportId}`, {
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                if (!response.ok) throw new Error('Failed to load report');
                
                const data = await response.json();
                console.log('Report data:', data);
                this.viewModal.data = data;
                this.showToast('info', 'Report viewed successfully');
            } catch (error) {
                console.error('Error:', error);
                this.showToast('error', 'Failed to load report details');
                this.viewModal.show = false;
            } finally {
                this.viewModal.loading = false;
            }
        },
        
        openStatusModal(reportId, currentStatus) {
            console.log('Opening status modal for report:', reportId);
            this.statusModal = {
                show: true,
                loading: false,
                reportId: reportId,
                selectedStatus: currentStatus
            };
        },
        
        async updateStatus() {
            if (!this.statusModal.selectedStatus) {
                this.showToast('error', 'Please select a status');
                return;
            }
            
            this.statusModal.loading = true;
            
            try {
                const response = await fetch(`/admin/reports/${this.statusModal.reportId}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        status: this.statusModal.selectedStatus
                    })
                });
                
                if (!response.ok) throw new Error('Failed to update status');
                
                const data = await response.json();
                
                // Update the status in the table
                const row = document.querySelector(`tr[data-report-id="${this.statusModal.reportId}"]`);
                if (row) {
                    const statusCell = row.querySelector('.status-badge');
                    if (statusCell) {
                        // Update badge color and text
                        const statusClasses = {
                            'Pending': 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200',
                            'Reviewed': 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200',
                            'Resolved': 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200'
                        };
                        const statusIcons = {
                            'Pending': 'fa-hourglass-end',
                            'Reviewed': 'fa-eye',
                            'Resolved': 'fa-check-circle'
                        };
                        
                        statusCell.className = `inline-flex items-center gap-2 px-3 py-1 text-xs font-semibold rounded-full status-badge ${statusClasses[this.statusModal.selectedStatus]}`;
                        statusCell.innerHTML = `<i class="fas ${statusIcons[this.statusModal.selectedStatus]}"></i>${this.statusModal.selectedStatus}`;
                    }
                }
                
                this.showToast('success', `Status updated to ${this.statusModal.selectedStatus}`);
                this.statusModal.show = false;
            } catch (error) {
                console.error('Error:', error);
                this.showToast('error', 'Failed to update status');
            } finally {
                this.statusModal.loading = false;
            }
        },
        
        openDeleteModal(reportId, reportName) {
            console.log('Opening delete modal for report:', reportId);
            
            Swal.fire({
                title: 'Confirm Deletion',
                html: `
                    <div class="text-left">
                        <p class="text-gray-700 dark:text-gray-300 mb-2">Are you sure you want to delete this report?</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Report from: <span class="font-semibold">${reportName}</span></p>
                        <p class="text-sm text-red-600 dark:text-red-400 mt-2"><strong>This action cannot be undone.</strong></p>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="fas fa-trash-alt mr-2"></i>Yes, Delete',
                cancelButtonText: 'Cancel',
                customClass: {
                    popup: 'dark:bg-gray-800',
                    title: 'dark:text-white',
                    htmlContainer: 'dark:text-gray-300'
                },
                showLoaderOnConfirm: true,
                preConfirm: async () => {
                    try {
                        const response = await fetch(`/admin/reports/${reportId}`, {
                            method: 'DELETE',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            }
                        });
                        
                        if (!response.ok) throw new Error('Failed to delete report');
                        
                        return true;
                    } catch (error) {
                        Swal.showValidationMessage(`Request failed: ${error.message}`);
                        return false;
                    }
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    // Fade out and remove the row
                    const row = document.querySelector(`tr[data-report-id="${reportId}"]`);
                    if (row) {
                        row.style.transition = 'opacity 0.3s ease-out';
                        row.style.opacity = '0';
                        setTimeout(() => {
                            row.remove();
                        }, 300);
                    }
                    
                    this.showToast('success', 'Report deleted successfully');
                    
                    Swal.fire({
                        title: 'Deleted!',
                        text: 'Report has been deleted successfully.',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        }
    }
}
</script>
@endsection
