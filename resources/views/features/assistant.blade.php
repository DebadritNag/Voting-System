<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Assistant - Voter's Club</title>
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
            <div class="inline-block w-20 h-20 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center text-5xl mb-6">💬</div>
            <h1 class="text-5xl md:text-6xl font-bold mb-6">AI Assistant - E-Vortex</h1>
            <p class="text-xl md:text-2xl opacity-95 max-w-2xl mx-auto">24/7 intelligent support powered by E-Vortex AI for seamless voting assistance</p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <!-- Core Features -->
        <section class="mb-24">
            <h2 class="text-4xl font-bold mb-12 text-gray-900 dark:text-white">E-Vortex AI Capabilities</h2>
            <div class="grid md:grid-cols-2 gap-12">
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">🤖</div>
                    <h3 class="text-2xl font-bold mb-4">Intelligent Responses</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        E-Vortex AI understands natural language questions and provides accurate, helpful responses instantly. Ask about voting procedures, candidate information, election dates, registration requirements, or technical support. The AI learns from interactions to provide increasingly personalized assistance over time.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Natural language processing</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Context-aware responses</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Continuous learning</li>
                    </ul>
                </div>
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">⏰</div>
                    <h3 class="text-2xl font-bold mb-4">24/7 Availability</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Get instant help anytime, anywhere. E-Vortex AI is available 24/7 without waiting for human support staff. Perfect for voters who have questions during voting or need late-night assistance. No login required to access basic information and help resources.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Round-the-clock support</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Instant responses</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> No wait times</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Language & Accessibility -->
        <section class="mb-24">
            <h2 class="text-4xl font-bold mb-12 text-gray-900 dark:text-white">Multilingual & Accessible Support</h2>
            <div class="grid md:grid-cols-2 gap-12">
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">🌍</div>
                    <h3 class="text-2xl font-bold mb-4">Multilingual Support</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        E-Vortex AI communicates fluently in English, Hindi, and Bengali. Ask questions in your preferred language and get responses in the same language. The AI maintains conversation history and context across language switches for seamless multilingual interactions.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> English support</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Hindi support</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Bengali support</li>
                    </ul>
                </div>
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-red-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">♿</div>
                    <h3 class="text-2xl font-bold mb-4">Accessibility Features</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Fully accessible chat interface with screen reader support and keyboard navigation. Text-based communication makes it accessible to deaf and hard-of-hearing users. Simple, clear language ensures readability for all users regardless of education level or tech-savviness.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Screen reader compatible</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Keyboard navigation</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Clear communication</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Knowledge Base -->
        <section class="mb-24">
            <h2 class="text-4xl font-bold mb-12 text-gray-900 dark:text-white">Comprehensive Knowledge Base</h2>
            <div class="grid md:grid-cols-2 gap-12">
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">📚</div>
                    <h3 class="text-2xl font-bold mb-4">Election Information</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Ask about upcoming elections, voting dates, polling locations, candidate information, and election results. E-Vortex AI has access to comprehensive election databases and can answer questions about voting procedures, eligibility requirements, and registration deadlines.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Election schedules</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Candidate profiles</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Voting procedures</li>
                    </ul>
                </div>
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-pink-500 to-rose-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">🛠️</div>
                    <h3 class="text-2xl font-bold mb-4">Technical Support</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Get help with platform issues, account problems, voting errors, or technical difficulties. E-Vortex AI can troubleshoot login issues, guide you through voting steps, explain features, and escalate complex issues to human support team when needed.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Account assistance</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Technical guidance</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Error resolution</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Key Features -->
        <section class="bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-2xl p-12 mb-24">
            <h2 class="text-3xl font-bold mb-8">E-Vortex AI Features</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <h4 class="text-xl font-bold mb-4">Intelligence</h4>
                    <ul class="space-y-2 opacity-90">
                        <li>✓ NLP powered</li>
                        <li>✓ Context-aware</li>
                        <li>✓ Always learning</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xl font-bold mb-4">Communication</h4>
                    <ul class="space-y-2 opacity-90">
                        <li>✓ 3 languages</li>
                        <li>✓ Natural speech</li>
                        <li>✓ Instant replies</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xl font-bold mb-4">Support</h4>
                    <ul class="space-y-2 opacity-90">
                        <li>✓ 24/7 available</li>
                        <li>✓ Human escalation</li>
                        <li>✓ Comprehensive</li>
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
