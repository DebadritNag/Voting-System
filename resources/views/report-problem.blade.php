@extends('layouts.app')

@section('header')
<h1 class="text-2xl font-bold text-white">Report a Problem</h1>
@endsection

@section('content')
<div class="space-y-8">
    <!-- Page Header -->
    <div class="mb-6">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-pink-500 rounded-xl flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-white text-xl"></i>
            </div>
            <div>
                <p class="text-gray-600 dark:text-gray-400">Help us improve by reporting issues</p>
            </div>
        </div>
    </div>

    <div class="max-w-4xl">
        <!-- Success Message (Laravel Session) -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 dark:bg-green-900 border-l-4 border-green-500 rounded-r-lg">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                    <p class="text-green-700 dark:text-green-200 font-medium">{{ session('success') }}</p>
                </div>
            </div>
        @endif
        
        <!-- Error Message (Laravel Session) -->
        @if(session('error'))
            <div class="mb-6 p-4 bg-red-100 dark:bg-red-900 border-l-4 border-red-500 rounded-r-lg">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-500 text-xl mr-3"></i>
                    <p class="text-red-700 dark:text-red-200 font-medium">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <!-- Success Message (AJAX) -->
        <div id="success-message" class="hidden mb-6 p-4 bg-green-100 dark:bg-green-900 border-l-4 border-green-500 rounded-r-lg">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                <p class="text-green-700 dark:text-green-200 font-medium">✅ Report submitted successfully! We'll review it within 24 hours.</p>
            </div>
        </div>

        <!-- Report Form Card -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 border border-gray-200 dark:border-gray-700">
            <div class="mb-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">
                    <i class="fas fa-bug text-red-500 mr-2"></i>What's the problem?
                </h3>
                <p class="text-gray-600 dark:text-gray-400">
                    Please provide as much detail as possible to help us resolve the issue quickly.
                </p>
            </div>

            <form id="report-form" method="POST" action="{{ route('report.store') }}" class="space-y-6">
                @csrf

                <!-- Name Field -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fas fa-user text-purple-600 mr-1"></i> Your Name
                    </label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="{{ Auth::user()->name }}"
                        required
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                        placeholder="Enter your name"
                    >
                    <p id="name-error" class="mt-1 text-sm text-red-600 hidden"></p>
                </div>

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fas fa-envelope text-purple-600 mr-1"></i> Email Address
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ Auth::user()->email }}"
                        required
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                        placeholder="your.email@example.com"
                    >
                    <p id="email-error" class="mt-1 text-sm text-red-600 hidden"></p>
                </div>

                <!-- Category Field -->
                <div>
                    <label for="category" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fas fa-tag text-purple-600 mr-1"></i> Problem Category
                    </label>
                    <select 
                        id="category" 
                        name="category" 
                        required
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all"
                    >
                        <option value="" disabled selected>Select a category</option>
                        <option value="Login Issues">Login Issues</option>
                        <option value="Voting Problems">Voting Problems</option>
                        <option value="Technical Error">Technical Error</option>
                        <option value="Account Issues">Account Issues</option>
                        <option value="Results Display">Results Display</option>
                        <option value="Email Verification">Email Verification</option>
                        <option value="Other">Other</option>
                    </select>
                    <p id="category-error" class="mt-1 text-sm text-red-600 hidden"></p>
                </div>

                <!-- Problem Description -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        <i class="fas fa-comment-alt text-purple-600 mr-1"></i> Problem Description
                    </label>
                    <textarea 
                        id="description" 
                        name="description" 
                        rows="6"
                        required
                        minlength="10"
                        class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all resize-none"
                        placeholder="Please describe the problem you encountered in detail...&#10;&#10;Include:&#10;• What were you trying to do?&#10;• What happened?&#10;• What did you expect to happen?&#10;• Any error messages?"
                    ></textarea>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Minimum 10 characters</p>
                    <p id="description-error" class="mt-1 text-sm text-red-600 hidden"></p>
                </div>

                <!-- Submit Button -->
                <div class="flex gap-4">
                    <button 
                        type="submit" 
                        id="submit-btn"
                        class="flex-1 bg-gradient-to-r from-red-600 to-pink-600 text-white font-bold py-3 px-6 rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 flex items-center justify-center"
                    >
                        <i class="fas fa-paper-plane mr-2"></i>
                        Submit Report
                    </button>
                    <a 
                        href="{{ route('dashboard') }}" 
                        class="flex-1 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 font-semibold py-3 px-6 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-all duration-300 flex items-center justify-center"
                    >
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </a>
                </div>
            </form>
        </div>

        <!-- Contact Support Card -->
        <div class="mt-8 bg-gradient-to-br from-blue-50 to-purple-50 dark:from-gray-800 dark:to-gray-800 rounded-xl shadow-lg p-8 border border-blue-200 dark:border-gray-700">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">
                <i class="fas fa-headset text-blue-600 mr-2"></i>Need Immediate Help?
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-envelope text-white text-xl"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 dark:text-white mb-1">Email Support</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">We'll respond within 24 hours</p>
                        <a href="mailto:support@votersclub.com" class="text-blue-600 dark:text-blue-400 font-semibold hover:underline">
                            support@votersclub.com
                        </a>
                    </div>
                </div>

                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-comments text-white text-xl"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 dark:text-white mb-1">Live Chat</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">Chat with our AI assistant</p>
                        <button onclick="document.getElementById('vibe-coder-btn').click()" class="text-purple-600 dark:text-purple-400 font-semibold hover:underline">
                            Open Chat Assistant <i class="fas fa-arrow-right ml-1"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="mt-8 bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 border border-gray-200 dark:border-gray-700">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6">
                <i class="fas fa-question-circle text-yellow-600 mr-2"></i>Common Issues & Solutions
            </h3>
            <div class="space-y-4">
                <details class="group">
                    <summary class="flex items-center justify-between cursor-pointer p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-all">
                        <span class="font-semibold text-gray-900 dark:text-white">Can't login to my account</span>
                        <i class="fas fa-chevron-down group-open:rotate-180 transition-transform text-gray-600 dark:text-gray-400"></i>
                    </summary>
                    <div class="p-4 text-gray-600 dark:text-gray-400">
                        Try resetting your password using the "Forgot Password" link on the login page. If that doesn't work, contact support.
                    </div>
                </details>

                <details class="group">
                    <summary class="flex items-center justify-between cursor-pointer p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-all">
                        <span class="font-semibold text-gray-900 dark:text-white">My vote wasn't recorded</span>
                        <i class="fas fa-chevron-down group-open:rotate-180 transition-transform text-gray-600 dark:text-gray-400"></i>
                    </summary>
                    <div class="p-4 text-gray-600 dark:text-gray-400">
                        Check your voting history in the elections section. If you don't see your vote, report the issue immediately with election details.
                    </div>
                </details>

                <details class="group">
                    <summary class="flex items-center justify-between cursor-pointer p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-all">
                        <span class="font-semibold text-gray-900 dark:text-white">Email verification not received</span>
                        <i class="fas fa-chevron-down group-open:rotate-180 transition-transform text-gray-600 dark:text-gray-400"></i>
                    </summary>
                    <div class="p-4 text-gray-600 dark:text-gray-400">
                        Check your spam/junk folder. You can also use the "Resend Verification Email" button on the verification page.
                    </div>
                </details>

                <details class="group">
                    <summary class="flex items-center justify-between cursor-pointer p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-all">
                        <span class="font-semibold text-gray-900 dark:text-white">Page is not loading or showing errors</span>
                        <i class="fas fa-chevron-down group-open:rotate-180 transition-transform text-gray-600 dark:text-gray-400"></i>
                    </summary>
                    <div class="p-4 text-gray-600 dark:text-gray-400">
                        Try clearing your browser cache and cookies. If the problem persists, try a different browser or report the issue.
                    </div>
                </details>
            </div>
        </div>
    </div>
</div>
@endsection

<script>
    document.getElementById('report-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('submit-btn');
        const successMessage = document.getElementById('success-message');
        
        // Clear previous errors
        document.querySelectorAll('[id$="-error"]').forEach(el => el.classList.add('hidden'));
        
        // Disable submit button
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Submitting...';
        
        const formData = new FormData(this);
        const data = Object.fromEntries(formData);
        
        try {
            const response = await fetch('{{ route("report.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('[name="_token"]').value,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            });
            
            const result = await response.json();
            
            if (response.ok && result.success) {
                // Show success message
                successMessage.classList.remove('hidden');
                // Clear form fields (but keep name and email)
                document.getElementById('description').value = '';
                document.getElementById('category').value = '';
                // Scroll to top
                window.scrollTo({ top: 0, behavior: 'smooth' });
                // Hide success message after 5 seconds
                setTimeout(() => {
                    successMessage.classList.add('hidden');
                }, 5000);
            } else {
                // Handle validation errors
                if (result.errors) {
                    for (const [field, messages] of Object.entries(result.errors)) {
                        const errorEl = document.getElementById(`${field}-error`);
                        if (errorEl) {
                            errorEl.textContent = messages[0];
                            errorEl.classList.remove('hidden');
                        }
                    }
                } else if (result.message) {
                    alert(result.message);
                }
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred while submitting your report. Please try again.');
        } finally {
            // Re-enable submit button
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i>Submit Report';
        }
    });
</script>
