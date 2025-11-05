@extends('layouts.app')

@section('header')
<h1 class="text-2xl font-bold text-white">Profile Settings</h1>
@endsection

@section('content')
<div class="max-w-4xl space-y-6">
            <!-- Profile Information Card -->
            <div class="p-6 sm:p-8 bg-white dark:bg-slate-800 shadow-lg dark:shadow-2xl sm:rounded-2xl hover:shadow-xl dark:hover:shadow-2xl transition-all duration-300">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Update Password Card -->
            <div class="p-6 sm:p-8 bg-white dark:bg-slate-800 shadow-lg dark:shadow-2xl sm:rounded-2xl hover:shadow-xl dark:hover:shadow-2xl transition-all duration-300">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Delete Account Card -->
            <div class="p-6 sm:p-8 bg-white dark:bg-slate-800 shadow-lg dark:shadow-2xl sm:rounded-2xl hover:shadow-xl dark:hover:shadow-2xl transition-all duration-300">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
            </div>
</div>
@endsection
