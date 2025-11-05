@extends('layouts.app')

@section('header')
<h1 class="text-2xl font-bold text-white">{{ isset($election) ? 'Edit Election' : 'Create Election' }}</h1>
@endsection

@section('content')
<div class="max-w-2xl">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ isset($election) ? route('elections.update', $election) : route('elections.store') }}" method="POST">
                    @csrf
                    @if(isset($election))
                        @method('PUT')
                    @endif

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Title</label>
                        <input type="text" name="title" required value="{{ $election->title ?? '' }}" placeholder="Enter election title" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-purple-500 focus:ring focus:ring-purple-200 dark:focus:ring-purple-800 placeholder-gray-400 dark:placeholder-gray-500 @error('title') !border-red-500 dark:!border-red-500 @enderror">
                        @error('title')
                            <p class="text-red-500 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
                        <textarea name="description" rows="4" placeholder="Enter election description (optional)" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-purple-500 focus:ring focus:ring-purple-200 dark:focus:ring-purple-800 placeholder-gray-400 dark:placeholder-gray-500 @error('description') !border-red-500 dark:!border-red-500 @enderror">{{ $election->description ?? '' }}</textarea>
                        @error('description')
                            <p class="text-red-500 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Start Date</label>
                            <input type="datetime-local" name="start_date" required value="{{ isset($election) && $election->start_date ? $election->start_date->format('Y-m-d\TH:i') : '' }}" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-purple-500 focus:ring focus:ring-purple-200 dark:focus:ring-purple-800 @error('start_date') !border-red-500 dark:!border-red-500 @enderror">
                            @error('start_date')
                                <p class="text-red-500 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">End Date</label>
                            <input type="datetime-local" name="end_date" required value="{{ isset($election) && $election->end_date ? $election->end_date->format('Y-m-d\TH:i') : '' }}" class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-purple-500 focus:ring focus:ring-purple-200 dark:focus:ring-purple-800 @error('end_date') !border-red-500 dark:!border-red-500 @enderror">
                            @error('end_date')
                                <p class="text-red-500 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                        <select name="status" required class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:border-purple-500 focus:ring focus:ring-purple-200 dark:focus:ring-purple-800 @error('status') !border-red-500 dark:!border-red-500 @enderror">
                            <option value="Upcoming" {{ isset($election) && $election->status === 'Upcoming' ? 'selected' : '' }}>Upcoming</option>
                            <option value="Active" {{ isset($election) && $election->status === 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Closed" {{ isset($election) && $election->status === 'Closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                        @error('status')
                            <p class="text-red-500 dark:text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-2">
                        <button type="submit" class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-6 py-2 rounded-lg hover:shadow-lg transform hover:scale-105 transition-all duration-200 font-medium">
                            <i class="fas fa-save mr-2"></i>{{ isset($election) ? __('Update Election') : __('Create Election') }}
                        </button>
                        <a href="{{ route('elections.index') }}" class="bg-gray-500 dark:bg-gray-700 text-white px-6 py-2 rounded-lg hover:bg-gray-600 dark:hover:bg-gray-600 transition-all duration-200 font-medium inline-flex items-center">
                            <i class="fas fa-times mr-2"></i>{{ __('Cancel') }}
                        </a>
                    </div>
                </form>
            </div>
</div>
@endsection
