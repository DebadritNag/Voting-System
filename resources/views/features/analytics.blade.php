<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Analytics Dashboard - Voter's Club</title>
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
            <div class="inline-block w-20 h-20 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center text-5xl mb-6">📊</div>
            <h1 class="text-5xl md:text-6xl font-bold mb-6">Live Analytics Dashboard</h1>
            <p class="text-xl md:text-2xl opacity-95 max-w-2xl mx-auto">Real-time insights with interactive charts and comprehensive voting metrics</p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <!-- Real-Time Features -->
        <section class="mb-24">
            <h2 class="text-4xl font-bold mb-12 text-gray-900 dark:text-white">Real-Time Voting Analytics</h2>
            <div class="grid md:grid-cols-2 gap-12">
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">📈</div>
                    <h3 class="text-2xl font-bold mb-4">Live Vote Tracking</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Watch votes update in real-time as they are cast. The dashboard displays instant vote tallies for each candidate with automatic updates every few seconds. Voters can see their vote registered immediately, while admins monitor the election progress live. Participation metrics update dynamically.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Real-time vote counts</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Live participation rates</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Auto-refreshing data</li>
                    </ul>
                </div>
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">📊</div>
                    <h3 class="text-2xl font-bold mb-4">Visual Charts & Graphs</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Comprehensive visualizations make it easy to understand voting patterns at a glance. Line charts show voting trends over time, bar charts compare candidate performance, and pie charts display vote distribution. Zoom and filter capabilities let you drill down into specific data points for deeper analysis.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Interactive charts</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Trend analysis</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Zoomable graphs</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Admin Dashboard -->
        <section class="mb-24">
            <h2 class="text-4xl font-bold mb-12 text-gray-900 dark:text-white">Administrative Dashboard</h2>
            <div class="grid md:grid-cols-2 gap-12">
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">👥</div>
                    <h3 class="text-2xl font-bold mb-4">Participation Metrics</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Monitor voter participation in real-time. See how many eligible voters have voted, total registered voters, and participation percentages. Track peak voting times and identify patterns in voter behavior. Historical comparisons help assess engagement trends across different elections.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Participation rates</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Voter engagement</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Peak hours</li>
                    </ul>
                </div>
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-red-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">🎯</div>
                    <h3 class="text-2xl font-bold mb-4">Detailed Results Export</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Export comprehensive election results in multiple formats (CSV, PDF, Excel). Detailed reports include vote distributions, candidate performance analytics, demographic breakdowns, and audit trails. Customize reports by election, date range, or candidate. Share findings securely with stakeholders.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Multi-format exports</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Custom reports</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Audit trails</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Features Highlight -->
        <section class="bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-2xl p-12 mb-24">
            <h2 class="text-3xl font-bold mb-8">Dashboard Features</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <h4 class="text-xl font-bold mb-4">Analytics Tools</h4>
                    <ul class="space-y-2 opacity-90">
                        <li>✓ Voting trend analysis</li>
                        <li>✓ Demographic insights</li>
                        <li>✓ Performance comparison</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xl font-bold mb-4">Data Visualization</h4>
                    <ul class="space-y-2 opacity-90">
                        <li>✓ Real-time charts</li>
                        <li>✓ Customizable views</li>
                        <li>✓ Export options</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xl font-bold mb-4">Admin Controls</h4>
                    <ul class="space-y-2 opacity-90">
                        <li>✓ Election monitoring</li>
                        <li>✓ User management</li>
                        <li>✓ Report generation</li>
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
