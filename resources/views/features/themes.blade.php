<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dark & Light Modes - Voter's Club</title>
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
            <div class="inline-block w-20 h-20 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center text-5xl mb-6">🌙</div>
            <h1 class="text-5xl md:text-6xl font-bold mb-6">Dark & Light Modes</h1>
            <p class="text-xl md:text-2xl opacity-95 max-w-2xl mx-auto">Comfortable voting experience with beautiful themes designed for any lighting condition</p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <!-- Theme Features -->
        <section class="mb-24">
            <h2 class="text-4xl font-bold mb-12 text-gray-900 dark:text-white">Theme Features</h2>
            <div class="grid md:grid-cols-2 gap-12">
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">☀️</div>
                    <h3 class="text-2xl font-bold mb-4">Light Mode</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        The elegant light mode provides a clean, professional appearance perfect for daytime voting. Bright backgrounds with dark text ensure excellent readability in well-lit environments. Soft shadows and subtle colors reduce eye strain during extended voting sessions.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Clean, professional design</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> High contrast text</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Reduces eye strain</li>
                    </ul>
                </div>
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">🌙</div>
                    <h3 class="text-2xl font-bold mb-4">Dark Mode</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        The stunning dark mode features a sophisticated dark interface with vibrant accent colors. Perfect for evening voting sessions, dark mode reduces blue light exposure and is easier on the eyes in low-light conditions. Modern design with smooth transitions between elements.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Elegant dark design</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Reduced blue light</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Battery friendly</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Design System -->
        <section class="mb-24">
            <h2 class="text-4xl font-bold mb-12 text-gray-900 dark:text-white">Design System & Consistency</h2>
            <div class="grid md:grid-cols-2 gap-12">
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">🎨</div>
                    <h3 class="text-2xl font-bold mb-4">Unified Design Language</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Both themes follow the same design principles and component library for consistency across the application. The same beautiful gradients, typography, and spacing work perfectly in both light and dark modes. Every element is carefully crafted for visual harmony.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Consistent components</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Unified typography</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Harmonious spacing</li>
                    </ul>
                </div>
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-red-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">✨</div>
                    <h3 class="text-2xl font-bold mb-4">Smooth Transitions</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Switching between light and dark modes is instant and seamless with smooth CSS transitions. No page reload required - the theme changes dynamically while you work. Your preference is saved automatically in local storage for persistence across sessions.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Instant switching</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Smooth animations</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Auto-saved preference</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Accessibility Benefits -->
        <section class="mb-24">
            <h2 class="text-4xl font-bold mb-12 text-gray-900 dark:text-white">Accessibility & Comfort</h2>
            <div class="grid md:grid-cols-2 gap-12">
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">♿</div>
                    <h3 class="text-2xl font-bold mb-4">Enhanced Accessibility</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Both themes meet WCAG accessibility standards with proper contrast ratios. Dark mode is particularly beneficial for users with light sensitivity or astigmatism. High contrast text ensures readability for users with visual impairments.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> WCAG compliant</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> High contrast text</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Screen reader support</li>
                    </ul>
                </div>
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-pink-500 to-rose-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">👁️</div>
                    <h3 class="text-2xl font-bold mb-4">Comfort Features</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Dark mode reduces blue light exposure, particularly helpful for evening voting sessions. Softer colors in both modes minimize eye strain during extended use. Adjustable text sizes and zoom levels further enhance comfort for all users.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Blue light reduction</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Eye comfort focus</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Text scaling</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Key Features -->
        <section class="bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-2xl p-12 mb-24">
            <h2 class="text-3xl font-bold mb-8">Theme Benefits</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <h4 class="text-xl font-bold mb-4">Visual Design</h4>
                    <ul class="space-y-2 opacity-90">
                        <li>✓ Modern gradient design</li>
                        <li>✓ Smooth transitions</li>
                        <li>✓ Beautiful animations</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xl font-bold mb-4">User Experience</h4>
                    <ul class="space-y-2 opacity-90">
                        <li>✓ Instant theme switching</li>
                        <li>✓ Preference persistence</li>
                        <li>✓ Responsive design</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xl font-bold mb-4">Accessibility</h4>
                    <ul class="space-y-2 opacity-90">
                        <li>✓ WCAG compliance</li>
                        <li>✓ High contrast</li>
                        <li>✓ Keyboard navigation</li>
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
