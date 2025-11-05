@extends('layouts.app')

@section('content')
<!-- Page Header -->
<div class="mb-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white">
                <i class="fas fa-user-plus mr-2 text-purple-600"></i>{{ isset($candidate) ? __('messages.edit_candidate') : __('messages.create_candidate') }}
            </h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">{{ isset($candidate) ? 'Update candidate information' : 'Add a new candidate to an election' }}</p>
        </div>
    </div>
</div>

<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700">
    <div class="p-6 text-gray-900 dark:text-gray-100">
        <form action="{{ isset($candidate) ? route('candidates.update', $candidate) : route('candidates.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($candidate))
                @method('PUT')
            @endif

            <!-- Election Selection -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    <i class="fas fa-vote-yea mr-2 text-purple-600"></i>{{ __('messages.elections') }}
                </label>
                <select name="election_id" required class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 @error('election_id') border-red-500 @enderror">
                    <option value="">Select an election</option>
                    @foreach($elections as $election)
                        <option value="{{ $election->id }}" {{ (isset($candidate) && $candidate->election_id == $election->id) ? 'selected' : '' }}>
                            {{ $election->title }}
                        </option>
                    @endforeach
                </select>
                @error('election_id')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Candidate Name -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    <i class="fas fa-user mr-2 text-purple-600"></i>Candidate Name
                </label>
                <input type="text" name="name" required value="{{ $candidate->name ?? old('name') }}" class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 @error('name') border-red-500 @enderror" placeholder="Enter candidate name">
                @error('name')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Party Name -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    <i class="fas fa-flag mr-2 text-purple-600"></i>Political Party
                </label>
                <input type="text" name="party" required value="{{ $candidate->party ?? old('party') }}" class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 @error('party') border-red-500 @enderror" placeholder="Enter party name">
                @error('party')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Photo Upload -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    <i class="fas fa-image mr-2 text-purple-600"></i>Candidate Photo (Optional)
                </label>
                @if(isset($candidate) && $candidate->photo)
                    <div class="mb-4">
                        <div class="flex items-center gap-4">
                            <img src="{{ asset('storage/' . $candidate->photo) }}" alt="{{ $candidate->name }}" class="w-24 h-24 rounded-lg object-cover border border-gray-300 dark:border-gray-600">
                            <div>
                                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Current photo</p>
                                <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">Upload a new photo to replace it</p>
                            </div>
                        </div>
                    </div>
                @endif
                <input type="file" name="photo" accept="image/*" class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 @error('photo') border-red-500 @enderror">
                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400"><i class="fas fa-info-circle mr-1"></i>Accepted formats: JPG, PNG, GIF (Max 2MB)</p>
                @error('photo')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all">
                    <i class="fas fa-save mr-2"></i>{{ isset($candidate) ? 'Update Candidate' : 'Create Candidate' }}
                </button>
                <a href="{{ route('candidates.index') }}" class="inline-flex items-center px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition-all">
                    <i class="fas fa-times mr-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
