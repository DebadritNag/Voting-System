<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                    <i class="fas fa-file-alt text-purple-600 mr-2"></i>{{ __('Report Details') }}
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Report #{{ $report->id }}</p>
            </div>
            <a href="{{ route('reports.index') }}" class="px-4 py-2 bg-gray-500 dark:bg-gray-700 text-white font-semibold rounded-lg hover:bg-gray-600 dark:hover:bg-gray-600 transition-all flex items-center gap-2">
                <i class="fas fa-arrow-left"></i>{{ __('Back') }}
            </a>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Report Information Card -->
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
                    <i class="fas fa-info-circle text-blue-600"></i>{{ __('Report Information') }}
                </h3>

                <div class="space-y-6">
                    <!-- Voter Information -->
                    <div class="pb-6 border-b border-gray-200 dark:border-gray-700">
                        <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">{{ __('Voter Information') }}</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">{{ __('Name') }}</label>
                                <p class="mt-1 text-gray-900 dark:text-gray-100 font-medium">{{ $report->name }}</p>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">{{ __('Email') }}</label>
                                <p class="mt-1">
                                    <a href="mailto:{{ $report->email }}" class="text-blue-600 dark:text-blue-400 hover:underline font-medium">{{ $report->email }}</a>
                                </p>
                            </div>
                            @if($report->user)
                                <div>
                                    <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">{{ __('Account Name') }}</label>
                                    <p class="mt-1 text-gray-900 dark:text-gray-100 font-medium">{{ $report->user->name }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Problem Details -->
                    <div class="pb-6 border-b border-gray-200 dark:border-gray-700">
                        <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">{{ __('Problem Details') }}</h4>
                        <div class="space-y-4">
                            <div>
                                <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">{{ __('Category') }}</label>
                                <p class="mt-2">
                                    <span class="inline-block px-3 py-1 text-sm font-semibold rounded-full bg-indigo-100 dark:bg-indigo-900 text-indigo-800 dark:text-indigo-200">
                                        {{ $report->category }}
                                    </span>
                                </p>
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">{{ __('Description') }}</label>
                                <div class="mt-2 p-4 bg-gray-50 dark:bg-gray-900 rounded-lg border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-gray-100 whitespace-pre-wrap break-words">
                                    {{ $report->description }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status & Timeline -->
                    <div>
                        <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">{{ __('Timeline') }}</h4>
                        <div class="space-y-3">
                            <div class="flex items-center gap-4">
                                <div class="text-sm">
                                    <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">{{ __('Submitted') }}</label>
                                    <p class="mt-1 text-gray-900 dark:text-gray-100 font-medium">{{ $report->created_at->format('M d, Y H:i') }}</p>
                                </div>
                            </div>
                            @if($report->updated_at !== $report->created_at)
                                <div class="flex items-center gap-4">
                                    <div class="text-sm">
                                        <label class="text-xs font-semibold text-gray-600 dark:text-gray-400">{{ __('Last Updated') }}</label>
                                        <p class="mt-1 text-gray-900 dark:text-gray-100 font-medium">{{ $report->updated_at->format('M d, Y H:i') }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Status Card -->
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-flag text-purple-600"></i>{{ __('Status') }}
                </h3>

                @php
                    $statusClass = match($report->status) {
                        'Pending' => 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 border-yellow-300 dark:border-yellow-700',
                        'Reviewed' => 'bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 border-blue-300 dark:border-blue-700',
                        'Resolved' => 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 border-green-300 dark:border-green-700',
                        default => 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 border-gray-300 dark:border-gray-700'
                    };
                    $statusIcon = match($report->status) {
                        'Pending' => 'fa-hourglass-end',
                        'Reviewed' => 'fa-eye',
                        'Resolved' => 'fa-check-circle',
                        default => 'fa-question-circle'
                    };
                @endphp

                <div class="mb-6 p-4 rounded-lg border-2 {{ $statusClass }}">
                    <div class="flex items-center gap-3">
                        <i class="fas {{ $statusIcon }} text-2xl"></i>
                        <div>
                            <p class="font-bold text-lg">{{ $report->status }}</p>
                        </div>
                    </div>
                </div>

                <!-- Status Update Form -->
                <div class="space-y-3">
                    <p class="text-xs font-semibold text-gray-600 dark:text-gray-400">{{ __('Update Status') }}</p>
                    
                    <form action="{{ route('reports.updateStatus', $report) }}" method="POST" class="space-y-2">
                        @csrf
                        @method('PATCH')
                        
                        @if($report->status !== 'Pending')
                            <button type="submit" name="status" value="Pending" class="w-full px-4 py-2 text-sm font-semibold rounded-lg bg-yellow-100 hover:bg-yellow-200 dark:bg-yellow-900 dark:hover:bg-yellow-800 text-yellow-800 dark:text-yellow-200 transition-all flex items-center justify-center gap-2">
                                <i class="fas fa-hourglass-end"></i>{{ __('Mark as Pending') }}
                            </button>
                        @endif

                        @if($report->status !== 'Reviewed')
                            <button type="submit" name="status" value="Reviewed" class="w-full px-4 py-2 text-sm font-semibold rounded-lg bg-blue-100 hover:bg-blue-200 dark:bg-blue-900 dark:hover:bg-blue-800 text-blue-800 dark:text-blue-200 transition-all flex items-center justify-center gap-2">
                                <i class="fas fa-eye"></i>{{ __('Mark as Reviewed') }}
                            </button>
                        @endif

                        @if($report->status !== 'Resolved')
                            <button type="submit" name="status" value="Resolved" class="w-full px-4 py-2 text-sm font-semibold rounded-lg bg-green-100 hover:bg-green-200 dark:bg-green-900 dark:hover:bg-green-800 text-green-800 dark:text-green-200 transition-all flex items-center justify-center gap-2">
                                <i class="fas fa-check-circle"></i>{{ __('Mark as Resolved') }}
                            </button>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Action Card -->
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-tools text-purple-600"></i>{{ __('Actions') }}
                </h3>

                <div class="space-y-3">
                    <!-- Email Contact -->
                    <a href="mailto:{{ $report->email }}" class="w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-all flex items-center justify-center gap-2">
                        <i class="fas fa-envelope"></i>{{ __('Send Email') }}
                    </a>

                    <!-- Delete -->
                    <form action="{{ route('reports.destroy', $report) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this report?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition-all flex items-center justify-center gap-2">
                            <i class="fas fa-trash-alt"></i>{{ __('Delete Report') }}
                        </button>
                    </form>
                </div>
            </div>

            <!-- Report Stats -->
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                    <i class="fas fa-chart-bar text-purple-600"></i>{{ __('Details') }}
                </h3>

                <div class="space-y-4 text-sm">
                    <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-900 rounded-lg">
                        <span class="text-gray-600 dark:text-gray-400">{{ __('Report ID') }}</span>
                        <span class="font-bold text-gray-900 dark:text-gray-100">#{{ $report->id }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-900 rounded-lg">
                        <span class="text-gray-600 dark:text-gray-400">{{ __('Created') }}</span>
                        <span class="font-bold text-gray-900 dark:text-gray-100">{{ $report->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
