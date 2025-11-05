<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Email Verification - {{ config('app.name', 'Voter\'s Club') }}</title>
    
    <!-- TailwindCSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    
    <!-- Custom Styles -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <!-- Font Awesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            transition: background 0.3s ease;
        }
        body.dark-mode {
            background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
        }
        .card-shadow {
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        .dark-mode .card-shadow {
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.6);
        }
        .dark-mode .bg-white {
            background-color: #1f2937 !important;
        }
        .dark-mode .text-gray-800 {
            color: #f3f4f6 !important;
        }
        .dark-mode .text-gray-700 {
            color: #d1d5db !important;
        }
        .dark-mode .text-gray-600 {
            color: #9ca3af !important;
        }
        .dark-mode .border-gray-200 {
            border-color: #374151 !important;
        }
        .dark-mode .bg-blue-50 {
            background-color: #1e3a8a !important;
        }
        .dark-mode .text-blue-900 {
            color: #dbeafe !important;
        }
        .dark-mode .text-blue-800 {
            color: #bfdbfe !important;
        }
        .dark-mode .bg-green-50 {
            background-color: #14532d !important;
        }
        .dark-mode .text-green-700 {
            color: #bbf7d0 !important;
        }
        .dark-mode .bg-yellow-50 {
            background-color: #713f12 !important;
        }
        .dark-mode .text-yellow-900 {
            color: #fef3c7 !important;
        }
        .dark-mode .text-yellow-800 {
            color: #fde68a !important;
        }
        .dark-mode .bg-gray-100 {
            background-color: #374151 !important;
        }
        .theme-toggle {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
    <!-- Theme Toggle Button -->
    <button id="theme-toggle" class="theme-toggle bg-white dark:bg-gray-800 p-3 rounded-full shadow-lg hover:shadow-xl transition-all duration-300">
        <svg id="sun-icon" class="w-6 h-6 text-yellow-500 hidden" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 2a1 1 0 011 1v2a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l-2.12-2.12a1 1 0 111.414-1.414l2.12 2.12a1 1 0 11-1.414 1.414zM2.05 6.464a1 1 0 111.414-1.414l2.12 2.12a1 1 0 11-1.414 1.414L2.05 6.464zm9.9 0a1 1 0 011.414 1.414l-2.12 2.12a1 1 0 11-1.414-1.414l2.12-2.12zm0 9.9a1 1 0 011.414-1.414l2.12 2.12a1 1 0 11-1.414 1.414l-2.12-2.12zm-9.9 0a1 1 0 011.414-1.414l2.12 2.12a1 1 0 01-1.414 1.414L2.05 15.464z"/>
        </svg>
        <svg id="moon-icon" class="w-6 h-6 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
        </svg>
    </button>

    <div class="w-full max-w-lg">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-block bg-white rounded-full p-4 shadow-lg mb-4">
                <i class="fas fa-envelope-open-text text-5xl text-purple-600"></i>
            </div>
            <h1 class="text-4xl font-bold text-white mb-2">{{ config('app.name', 'Voter\'s Club') }}</h1>
            <p class="text-purple-100 text-lg">Email Verification Required</p>
        </div>

        <!-- Verification Card -->
        <div class="bg-white rounded-2xl card-shadow p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
                <i class="fas fa-shield-alt text-purple-600 mr-2"></i>2FA Email Verification
            </h2>

            <!-- Info Alert -->
            <div class="mb-6 p-4 bg-blue-50 border-l-4 border-blue-500 rounded-r-lg">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-blue-500 text-xl mr-3 mt-1"></i>
                    <div>
                        <h3 class="font-semibold text-blue-900 mb-1">Thank you for registering with 2FA!</h3>
                        <p class="text-sm text-blue-800">
                            Before you can access your account, please verify your email address by clicking the verification link we sent to your email.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Steps -->
            <div class="mb-6 space-y-3">
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-envelope text-purple-600"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Check your inbox</p>
                        <p class="text-sm text-gray-600">Look for an email from Voter's Club</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-link text-purple-600"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Click the verification link</p>
                        <p class="text-sm text-gray-600">This will confirm your email address</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="flex-shrink-0 w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-check-circle text-purple-600"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">You're all set!</p>
                        <p class="text-sm text-gray-600">Access your account immediately</p>
                    </div>
                </div>
            </div>

            <!-- Success Message -->
            @if (session('status') == 'verification-link-sent')
                <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 rounded-r-lg">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 text-xl mr-3"></i>
                        <p class="text-sm font-medium text-green-700">
                            A verification link has been sent to your email address!
                        </p>
                    </div>
                </div>
            @endif

            <!-- Development Mode Notice -->
            @if(config('app.env') === 'local')
                <div class="mb-6 p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded-r-lg">
                    <div class="flex items-start">
                        <i class="fas fa-code text-yellow-600 text-xl mr-3 mt-1"></i>
                        <div>
                            <h4 class="font-semibold text-yellow-900 mb-1">Development Mode: Check Logs</h4>
                            <p class="text-xs text-yellow-800">
                                Verification emails are logged to <code class="bg-yellow-100 px-1 rounded">storage/logs/laravel.log</code>. 
                                Check the logs to find the verification link.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Actions -->
            <div class="space-y-3">
                <p class="text-sm font-semibold text-gray-700 mb-2">Didn't receive the email?</p>
                
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold py-3 px-6 rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition duration-300">
                        <i class="fas fa-paper-plane mr-2"></i>Resend Verification Email
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full bg-gray-100 text-gray-700 font-medium py-3 px-6 rounded-lg border border-gray-300 hover:bg-gray-200 transition duration-300">
                        <i class="fas fa-sign-out-alt mr-2"></i>Change Email / Start Over
                    </button>
                </form>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-6 text-white text-sm">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'Voter\'s Club') }}. All rights reserved.</p>
        </div>
    </div>

    <script>
        // Theme Toggle Functionality
        (function() {
            const themeToggle = document.getElementById('theme-toggle');
            const sunIcon = document.getElementById('sun-icon');
            const moonIcon = document.getElementById('moon-icon');
            const body = document.body;

            // Load saved theme
            const savedTheme = localStorage.getItem('theme') || 'light';
            if (savedTheme === 'dark') {
                body.classList.add('dark-mode');
                sunIcon.classList.remove('hidden');
                moonIcon.classList.add('hidden');
            } else {
                body.classList.remove('dark-mode');
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
            }

            // Toggle theme on button click
            themeToggle.addEventListener('click', function() {
                body.classList.toggle('dark-mode');
                const isDark = body.classList.contains('dark-mode');
                
                if (isDark) {
                    sunIcon.classList.remove('hidden');
                    moonIcon.classList.add('hidden');
                    localStorage.setItem('theme', 'dark');
                } else {
                    sunIcon.classList.add('hidden');
                    moonIcon.classList.remove('hidden');
                    localStorage.setItem('theme', 'light');
                }
            });
        })();
    </script>
</body>
</html>
