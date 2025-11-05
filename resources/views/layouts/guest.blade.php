<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" id="html-root">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script>
            // Load theme immediately to prevent flashing
            (function() {
                try {
                    const htmlRoot = document.documentElement || document.querySelector('html');
                    const saved = localStorage.getItem('theme');
                    if (saved === 'dark') {
                        htmlRoot.classList.add('dark');
                    } else {
                        htmlRoot.classList.remove('dark');
                    }
                } catch(e) {}
            })();
        </script>
        <style>
            .auth-gradient {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
                position: relative;
                overflow: hidden;
            }
            .auth-gradient::before {
                content: '';
                position: absolute;
                top: -50%;
                right: -10%;
                width: 500px;
                height: 500px;
                background: rgba(255,255,255,0.1);
                border-radius: 50%;
                animation: float 6s ease-in-out infinite;
            }
            .auth-gradient::after {
                content: '';
                position: absolute;
                bottom: -30%;
                left: -5%;
                width: 400px;
                height: 400px;
                background: rgba(255,255,255,0.05);
                border-radius: 50%;
                animation: float 8s ease-in-out infinite reverse;
            }
            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(20px); }
            }
            .form-card {
                background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(255,255,255,0.9) 100%);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255,255,255,0.3);
                box-shadow: 0 8px 32px rgba(102, 126, 234, 0.1);
            }
            .dark .form-card {
                background: linear-gradient(135deg, rgba(31,41,55,0.95) 0%, rgba(17,24,39,0.9) 100%);
                border: 1px solid rgba(255,255,255,0.1);
            }
            .gradient-text {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased bg-white dark:bg-gray-900">
        <!-- Navigation Bar -->
        <nav class="bg-white dark:bg-gray-800 shadow-lg sticky top-0 z-40 backdrop-blur-md bg-opacity-95 dark:bg-opacity-95">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <a href="/" class="flex items-center gap-2">
                        <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-lg">V</span>
                        </div>
                        <span class="text-2xl font-bold gradient-text">Voter's Club</span>
                    </a>
                    <div class="flex items-center gap-4">
                        <!-- Theme Toggle -->
                        <button id="theme-toggle" class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                            <svg id="sun-icon" class="w-5 h-5 text-yellow-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10 2a1 1 0 011 1v2a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l-2.12-2.12a1 1 0 111.414-1.414l2.12 2.12a1 1 0 11-1.414 1.414zM2.05 6.464a1 1 0 111.414-1.414l2.12 2.12a1 1 0 11-1.414 1.414L2.05 6.464zm9.9 0a1 1 0 011.414 1.414l-2.12 2.12a1 1 0 11-1.414-1.414l2.12-2.12zm0 9.9a1 1 0 011.414-1.414l2.12 2.12a1 1 0 11-1.414 1.414l-2.12-2.12zm-9.9 0a1 1 0 011.414-1.414l2.12 2.12a1 1 0 01-1.414 1.414L2.05 15.464z"/>
                            </svg>
                            <svg id="moon-icon" class="w-5 h-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
                            </svg>
                        </button>

                        <!-- Language Toggle -->
                        <select id="language-select" class="px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-100 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:border-gray-400 dark:hover:border-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 appearance-none cursor-pointer" style="background-image: url('data:image/svg+xml;utf8,<svg fill=%23374151 height=%2724%27 viewBox=%270 0 24 24%27 width=%2724%27 xmlns=%27http://www.w3.org/2000/svg%27><path d=%27M7 10l5 5 5-5z%27/></svg>'); background-repeat: no-repeat; background-position: right 0.5rem center; background-size: 1.5em 1.5em; padding-right: 2.5rem;">
                            <option value="en" style="background-color: white; color: black;">English</option>
                            <option value="hi" style="background-color: white; color: black;">हिन्दी</option>
                            <option value="bn" style="background-color: white; color: black;">বাংলা</option>
                        </select>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
            <div class="w-full max-w-md">
                <!-- Decorative Element -->
                <div class="mb-8 text-center">
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-2">{{ config('app.name', 'Laravel') }}</h1>
                    <p class="text-gray-600 dark:text-gray-400">{{ __('messages.tagline') }}</p>
                </div>

                <!-- Form Card -->
                <div class="form-card rounded-2xl overflow-hidden">
                    {{ $slot }}
                </div>

                <!-- Footer Links -->
                <div class="mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
                    <p>{{ __('messages.tagline') }}</p>
                </div>
            </div>
        </div>

        <script>
            // Language Toggle Handler
            (function() {
                const languageSelect = document.getElementById('language-select');
                if (languageSelect) {
                    // Set current locale
                    const currentLocale = '{{ app()->getLocale() }}';
                    languageSelect.value = currentLocale || 'en';
                    
                    languageSelect.addEventListener('change', (e) => {
                        const lang = e.target.value;
                        localStorage.setItem('language', lang);
                        // Redirect to change locale
                        const currentUrl = window.location.href;
                        const separator = currentUrl.includes('?') ? '&' : '?';
                        const baseUrl = currentUrl.split('?')[0];
                        const newUrl = baseUrl + separator + 'locale=' + lang;
                        window.location.href = newUrl;
                    });
                }
            })();

            // Theme Toggle Handler
            (function() {
                const htmlRoot = document.documentElement;
                const themeToggle = document.getElementById('theme-toggle');
                const sunIcon = document.getElementById('sun-icon');
                const moonIcon = document.getElementById('moon-icon');

                function updateThemeIcons() {
                    const isDark = htmlRoot.classList.contains('dark');
                    if (isDark) {
                        sunIcon?.classList.remove('hidden');
                        moonIcon?.classList.add('hidden');
                    } else {
                        sunIcon?.classList.add('hidden');
                        moonIcon?.classList.remove('hidden');
                    }
                }

                // Initialize theme from localStorage
                function initTheme() {
                    const savedTheme = localStorage.getItem('theme');
                    if (savedTheme === 'dark') {
                        htmlRoot.classList.add('dark');
                    } else if (savedTheme === 'light') {
                        htmlRoot.classList.remove('dark');
                    }
                    updateThemeIcons();
                }

                if (themeToggle) {
                    themeToggle.addEventListener('click', () => {
                        htmlRoot.classList.toggle('dark');
                        const isDark = htmlRoot.classList.contains('dark');
                        localStorage.setItem('theme', isDark ? 'dark' : 'light');
                        updateThemeIcons();
                    });
                    
                    // Initialize on page load
                    initTheme();
                }
            })();
        </script>
    </body>
</html>
