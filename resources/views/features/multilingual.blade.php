<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multilingual Support - Voter's Club</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script>
        (function() {
            const saved = localStorage.getItem('theme');
            if (saved === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
        }
        .feature-card {
            transition: all 0.3s ease;
            border: 1px solid rgba(0,0,0,0.05);
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.2);
            border-color: #667eea;
        }
    </style>
</head>
<body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
    <!-- Navigation -->
    <nav class="bg-white dark:bg-gray-800 shadow-lg sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-lg">V</span>
                    </div>
                    <h1 class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">Voter's Club</h1>
                </a>
                <div class="flex items-center gap-4">
                    <button id="theme-toggle" class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700">
                        <svg id="sun-icon" class="w-5 h-5 text-yellow-500 hidden" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2a1 1 0 011 1v2a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l-2.12-2.12a1 1 0 111.414-1.414l2.12 2.12a1 1 0 11-1.414 1.414zM2.05 6.464a1 1 0 111.414-1.414l2.12 2.12a1 1 0 11-1.414 1.414L2.05 6.464zm9.9 0a1 1 0 011.414 1.414l-2.12 2.12a1 1 0 11-1.414-1.414l2.12-2.12zm0 9.9a1 1 0 011.414-1.414l2.12 2.12a1 1 0 11-1.414 1.414l-2.12-2.12zm-9.9 0a1 1 0 011.414-1.414l2.12 2.12a1 1 0 01-1.414 1.414L2.05 15.464z"/>
                        </svg>
                        <svg id="moon-icon" class="w-5 h-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Header -->
    <section class="hero-gradient text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-block w-20 h-20 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center text-5xl mb-6">🌐</div>
            <h1 class="text-5xl md:text-6xl font-bold mb-6">Multilingual Support</h1>
            <p class="text-xl md:text-2xl opacity-95 max-w-2xl mx-auto">Breaking language barriers with seamless translation for English, Hindi, and Bengali</p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <!-- Supported Languages -->
        <section class="mb-24">
            <h2 class="text-4xl font-bold mb-12 text-gray-900 dark:text-white">Supported Languages</h2>
            <div class="grid md:grid-cols-2 gap-12">
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">🇬🇧</div>
                    <h3 class="text-2xl font-bold mb-4">English</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Full interface support in English with comprehensive documentation and help resources. The primary language supports all features, settings, and administrative functions. Perfect for international users and global voting initiatives.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Complete translation</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> All features available</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Native speaker verified</li>
                    </ul>
                </div>
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-yellow-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">🇮🇳</div>
                    <h3 class="text-2xl font-bold mb-4">हिन्दी (Hindi)</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Complete Hindi translation serves millions of voters in India and Hindi-speaking communities worldwide. All interface elements, including elections, voting processes, and results pages are fully translated by professional linguists.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Professional translation</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Cultural adaptation</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Regional support</li>
                    </ul>
                </div>
            </div>
            <div class="grid md:grid-cols-2 gap-12 mt-12">
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-orange-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">🇧🇩</div>
                    <h3 class="text-2xl font-bold mb-4">বাংলা (Bengali)</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Complete Bengali support for voters in Bangladesh, West Bengal, and Bengali-speaking communities. All interface strings are carefully translated to maintain accessibility and clarity for native Bengali speakers. Full right-to-left text support.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Native translations</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> RTL support</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Community feedback</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Technical Implementation -->
        <section class="mb-24">
            <h2 class="text-4xl font-bold mb-12 text-gray-900 dark:text-white">Technical Implementation</h2>
            <div class="grid md:grid-cols-2 gap-12">
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">⚡</div>
                    <h3 class="text-2xl font-bold mb-4">Instant Language Switching</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Switch between languages instantly without page reload. Your language preference is saved in your profile and remembered across sessions. The interface updates dynamically while maintaining your current page context and data integrity.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Instant switching</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Preference persistence</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> No data loss</li>
                    </ul>
                </div>
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">🎯</div>
                    <h3 class="text-2xl font-bold mb-4">Accessible to All Users</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Language options are prominently displayed in the navigation menu and sidebar. No technical knowledge required to switch languages. Voter help documentation is available in all supported languages for maximum accessibility.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Easy language selector</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Help in all languages</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> User-friendly interface</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Future Expansion -->
        <section class="bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-2xl p-12 mb-24">
            <h2 class="text-3xl font-bold mb-8">Multilingual Features</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <h4 class="text-xl font-bold mb-4">Language Support</h4>
                    <ul class="space-y-2 opacity-90">
                        <li>✓ English</li>
                        <li>✓ Hindi</li>
                        <li>✓ Bengali</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xl font-bold mb-4">Interface Elements</h4>
                    <ul class="space-y-2 opacity-90">
                        <li>✓ Navigation menus</li>
                        <li>✓ Forms & inputs</li>
                        <li>✓ Help & documentation</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xl font-bold mb-4">Accessibility</h4>
                    <ul class="space-y-2 opacity-90">
                        <li>✓ Screen reader support</li>
                        <li>✓ Keyboard navigation</li>
                        <li>✓ High contrast mode</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Back to Features -->
        <div class="text-center">
            <a href="{{ route('home') }}#features" class="inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-lg font-semibold hover:shadow-lg transform hover:scale-105 transition-all">
                <i class="fas fa-arrow-left"></i> Back to Features
            </a>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-gray-400">&copy; 2025 Voter's Club. Secure. Transparent. Democratic.</p>
        </div>
    </footer>

    <!-- Theme Toggle Script -->
    <script>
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

            if (themeToggle) {
                themeToggle.addEventListener('click', () => {
                    htmlRoot.classList.toggle('dark');
                    localStorage.setItem('theme', htmlRoot.classList.contains('dark') ? 'dark' : 'light');
                    updateThemeIcons();
                });
                updateThemeIcons();
            }
        })();
    </script>
</body>
</html>
