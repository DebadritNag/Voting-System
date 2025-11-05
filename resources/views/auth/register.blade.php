<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - {{ config('app.name', 'Voter\'s Club') }}</title>
    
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
        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
        }
        .radio-card {
            transition: all 0.3s ease;
        }
        .radio-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .radio-card input:checked ~ .radio-content {
            border-color: #8b5cf6;
            background-color: #f3e8ff;
        }
        .dark-mode .radio-card input:checked ~ .radio-content {
            background-color: #4c1d95;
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
        .dark-mode .border-gray-300 {
            border-color: #4b5563 !important;
        }
        .dark-mode input {
            background-color: #374151 !important;
            color: #f3f4f6 !important;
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
    <!-- Back to Home Button -->
    <a href="{{ route('home') }}" class="fixed top-20 left-4 md:left-8 bg-white dark:bg-gray-800 p-3 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 text-purple-600 dark:text-purple-400 hover:scale-110" title="Back to Home">
        <i class="fas fa-arrow-left"></i>
    </a>

    <!-- Theme Toggle Button -->
    <button id="theme-toggle" class="theme-toggle bg-white dark:bg-gray-800 p-3 rounded-full shadow-lg hover:shadow-xl transition-all duration-300">
        <svg id="sun-icon" class="w-6 h-6 text-yellow-500 hidden" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 2a1 1 0 011 1v2a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l-2.12-2.12a1 1 0 111.414-1.414l2.12 2.12a1 1 0 11-1.414 1.414zM2.05 6.464a1 1 0 111.414-1.414l2.12 2.12a1 1 0 11-1.414 1.414L2.05 6.464zm9.9 0a1 1 0 011.414 1.414l-2.12 2.12a1 1 0 11-1.414-1.414l2.12-2.12zm0 9.9a1 1 0 011.414-1.414l2.12 2.12a1 1 0 11-1.414 1.414l-2.12-2.12zm-9.9 0a1 1 0 011.414-1.414l2.12 2.12a1 1 0 01-1.414 1.414L2.05 15.464z"/>
        </svg>
        <svg id="moon-icon" class="w-6 h-6 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
        </svg>
    </button>

    <div class="w-full max-w-2xl">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="inline-block bg-white rounded-full p-4 shadow-lg mb-4">
                <i class="fas fa-vote-yea text-5xl text-purple-600"></i>
            </div>
            <h1 class="text-4xl font-bold text-white mb-2">{{ config('app.name', 'Voter\'s Club') }}</h1>
            <p class="text-purple-100 text-lg">Create your account to get started</p>
        </div>

        <!-- Registration Card -->
        <div class="bg-white rounded-2xl card-shadow p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
                <i class="fas fa-user-plus text-purple-600 mr-2"></i>Register
            </h2>

            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                <!-- Name Input -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-user mr-1 text-purple-600"></i> Full Name
                    </label>
                    <div class="relative">
                        <input 
                            id="name" 
                            type="text" 
                            name="name" 
                            value="{{ old('name') }}" 
                            required 
                            autofocus 
                            placeholder="Enter your full name"
                            class="w-full pl-11 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200 hover:border-purple-400"
                        >
                        <i class="fas fa-user input-icon"></i>
                    </div>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-envelope mr-1 text-purple-600"></i> Email Address
                    </label>
                    <div class="relative">
                        <input 
                            id="email" 
                            type="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required 
                            placeholder="Enter your email address"
                            class="w-full pl-11 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200 hover:border-purple-400"
                        >
                        <i class="fas fa-envelope input-icon"></i>
                    </div>
                    @error('email')
                        <p class="mt-1 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Account Type -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        <i class="fas fa-users-cog mr-1 text-purple-600"></i> Account Type
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Voter Option -->
                        <label class="radio-card cursor-pointer">
                            <input 
                                type="radio" 
                                name="role" 
                                value="voter" 
                                {{ old('role', 'voter') === 'voter' ? 'checked' : '' }}
                                class="sr-only"
                            >
                            <div class="radio-content border-2 border-gray-300 rounded-lg p-4 text-center hover:border-purple-400">
                                <i class="fas fa-user-check text-3xl text-purple-600 mb-2"></i>
                                <h3 class="font-bold text-gray-800 mb-1">Voter</h3>
                                <p class="text-xs text-gray-600">Participate in elections</p>
                            </div>
                        </label>

                        <!-- Admin Option -->
                        <label class="radio-card cursor-pointer">
                            <input 
                                type="radio" 
                                name="role" 
                                value="admin" 
                                {{ old('role') === 'admin' ? 'checked' : '' }}
                                class="sr-only"
                            >
                            <div class="radio-content border-2 border-gray-300 rounded-lg p-4 text-center hover:border-purple-400">
                                <i class="fas fa-user-shield text-3xl text-purple-600 mb-2"></i>
                                <h3 class="font-bold text-gray-800 mb-1">Admin</h3>
                                <p class="text-xs text-gray-600">Manage elections & candidates</p>
                            </div>
                        </label>
                    </div>
                    @error('role')
                        <p class="mt-1 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Security Option -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">
                        <i class="fas fa-shield-alt mr-1 text-purple-600"></i> Security Option
                    </label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Normal Registration -->
                        <label class="radio-card cursor-pointer">
                            <input 
                                type="radio" 
                                name="enable_2fa" 
                                value="0" 
                                {{ old('enable_2fa', '0') === '0' ? 'checked' : '' }}
                                class="sr-only"
                            >
                            <div class="radio-content border-2 border-gray-300 rounded-lg p-4 text-center hover:border-purple-400">
                                <i class="fas fa-check-circle text-3xl text-green-600 mb-2"></i>
                                <h3 class="font-bold text-gray-800 mb-1">Normal</h3>
                                <p class="text-xs text-gray-600">Standard registration</p>
                            </div>
                        </label>

                        <!-- 2FA Option -->
                        <label class="radio-card cursor-pointer">
                            <input 
                                type="radio" 
                                name="enable_2fa" 
                                value="1" 
                                {{ old('enable_2fa') === '1' ? 'checked' : '' }}
                                class="sr-only"
                            >
                            <div class="radio-content border-2 border-gray-300 rounded-lg p-4 text-center hover:border-purple-400">
                                <i class="fas fa-lock text-3xl text-blue-600 mb-2"></i>
                                <h3 class="font-bold text-gray-800 mb-1">2FA Verification</h3>
                                <p class="text-xs text-gray-600">Email verification required</p>
                            </div>
                        </label>
                    </div>
                    @error('enable_2fa')
                        <p class="mt-1 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Admin Security Key (only shown when Admin role is selected) -->
                <div id="security-key-field" class="hidden">
                    <label for="security_key" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-key mr-1 text-purple-600"></i> Admin Security Key <span class="text-red-600">*</span>
                    </label>
                    <div class="relative">
                        <input 
                            id="security_key" 
                            type="password" 
                            name="security_key" 
                            value="{{ old('security_key') }}" 
                            placeholder="Enter admin security key"
                            class="w-full pl-11 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200 hover:border-purple-400"
                        >
                        <i class="fas fa-key input-icon"></i>
                        <button 
                            type="button" 
                            onclick="togglePassword('security_key', 'toggleSecurityKeyIcon')" 
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-purple-600 transition-colors"
                        >
                            <i id="toggleSecurityKeyIcon" class="fas fa-eye"></i>
                        </button>
                    </div>
                    <p class="mt-1 text-xs text-gray-600">
                        <i class="fas fa-info-circle mr-1"></i>Required for admin registration
                    </p>
                    @error('security_key')
                        <p class="mt-1 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password Input -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock mr-1 text-purple-600"></i> Password
                    </label>
                    <div class="relative">
                        <input 
                            id="password" 
                            type="password" 
                            name="password" 
                            required 
                            placeholder="Create a strong password"
                            class="w-full pl-11 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200 hover:border-purple-400"
                        >
                        <i class="fas fa-lock input-icon"></i>
                        <button 
                            type="button" 
                            onclick="togglePassword('password', 'togglePasswordIcon')" 
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-purple-600 transition-colors"
                        >
                            <i id="togglePasswordIcon" class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock mr-1 text-purple-600"></i> Confirm Password
                    </label>
                    <div class="relative">
                        <input 
                            id="password_confirmation" 
                            type="password" 
                            name="password_confirmation" 
                            required 
                            placeholder="Re-enter your password"
                            class="w-full pl-11 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition duration-200 hover:border-purple-400"
                        >
                        <i class="fas fa-lock input-icon"></i>
                        <button 
                            type="button" 
                            onclick="togglePassword('password_confirmation', 'togglePasswordConfirmIcon')" 
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-purple-600 transition-colors"
                        >
                            <i id="togglePasswordConfirmIcon" class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-4">
                    <button 
                        type="submit" 
                        class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold py-3 px-6 rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition duration-300"
                    >
                        <i class="fas fa-user-plus mr-2"></i>Create Account
                    </button>
                </div>

                <!-- Already Registered Link -->
                <div class="text-center pt-4 border-t border-gray-200">
                    <p class="text-gray-600">
                        Already have an account? 
                        <a href="{{ route('login') }}" class="text-purple-600 font-semibold hover:text-purple-800 transition duration-200">
                            <i class="fas fa-sign-in-alt mr-1"></i>Login here
                        </a>
                    </p>
                </div>
            </form>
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

        // Add animation on radio selection
        document.querySelectorAll('.radio-card input').forEach(input => {
            input.addEventListener('change', function() {
                // Remove previous selection styling
                this.closest('.grid').querySelectorAll('.radio-content').forEach(content => {
                    content.classList.remove('border-purple-600', 'bg-purple-50');
                });
                // Add styling to selected option
                if(this.checked) {
                    this.nextElementSibling.classList.add('border-purple-600', 'bg-purple-50');
                }
            });
            // Initialize checked state
            if(input.checked) {
                input.nextElementSibling.classList.add('border-purple-600', 'bg-purple-50');
            }
        });

        // Show/Hide Security Key field based on role selection
        const roleInputs = document.querySelectorAll('input[name="role"]');
        const securityKeyField = document.getElementById('security-key-field');
        const securityKeyInput = document.getElementById('security_key');
        
        function toggleSecurityKeyField() {
            const selectedRole = document.querySelector('input[name="role"]:checked')?.value;
            
            if (selectedRole === 'admin') {
                securityKeyField.classList.remove('hidden');
                securityKeyInput.setAttribute('required', 'required');
            } else {
                securityKeyField.classList.add('hidden');
                securityKeyInput.removeAttribute('required');
                securityKeyInput.value = ''; // Clear the field when hidden
            }
        }
        
        // Attach event listeners to role inputs
        roleInputs.forEach(input => {
            input.addEventListener('change', toggleSecurityKeyField);
        });
        
        // Initialize on page load (in case of old() values)
        toggleSecurityKeyField();

        // Password Toggle Functionality
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
