@extends('layouts.app')

@section('header')
<h1 class="text-2xl font-bold text-white">{{ __('messages.edit_election') ?? 'Edit Election' }}</h1>
@endsection

@section('content')

<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 text-gray-900 dark:text-gray-100">
        <form action="{{ route('elections.update', $election) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Election Title -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    <i class="fas fa-heading mr-2 text-purple-600"></i>Election Title
                </label>
                <input type="text" name="title" required value="{{ $election->title }}" placeholder="Enter election title" 
                       class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 @error('title') border-red-500 @enderror">
                @error('title')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    <i class="fas fa-align-left mr-2 text-purple-600"></i>Description
                </label>
                <textarea name="description" rows="4" placeholder="Enter election description" 
                          class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 @error('description') border-red-500 @enderror">{{ $election->description }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Date Fields -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fas fa-calendar-check mr-2 text-purple-600"></i>Start Date & Time
                    </label>
                    <input type="datetime-local" name="start_date" required value="{{ $election->start_date->format('Y-m-d\TH:i') }}" 
                           class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 @error('start_date') border-red-500 @enderror">
                    @error('start_date')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fas fa-calendar-times mr-2 text-purple-600"></i>End Date & Time
                    </label>
                    <input type="datetime-local" name="end_date" required value="{{ $election->end_date->format('Y-m-d\TH:i') }}" 
                           class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 @error('end_date') border-red-500 @enderror">
                    @error('end_date')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Status -->
            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    <i class="fas fa-info-circle mr-2 text-purple-600"></i>Election Status
                </label>
                <select name="status" required class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 @error('status') border-red-500 @enderror">
                    <option value="Upcoming" {{ $election->status === 'Upcoming' ? 'selected' : '' }}>⏰ Upcoming</option>
                    <option value="Active" {{ $election->status === 'Active' ? 'selected' : '' }}>🟢 Active</option>
                    <option value="Closed" {{ $election->status === 'Closed' ? 'selected' : '' }}>⚫ Closed</option>
                </select>
                @error('status')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t border-gray-100 dark:border-gray-700">
                <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all">
                    <i class="fas fa-save mr-2"></i>Update Election
                </button>
                <a href="{{ route('elections.show', $election) }}" class="inline-flex items-center px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition-all">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Election
                </a>
                <form action="{{ route('elections.destroy', $election) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this election? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full sm:w-auto inline-flex items-center px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition-all">
                        <i class="fas fa-trash-alt mr-2"></i>Delete Election
                    </button>
                </form>
            </div>
        </form>
    </div>
</div>
@endsection
