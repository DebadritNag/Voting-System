<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Military-Grade Security - Voter's Club</title>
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
            position: relative;
            overflow: hidden;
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
            <div class="inline-block w-20 h-20 bg-white bg-opacity-20 rounded-2xl flex items-center justify-center text-5xl mb-6">🔒</div>
            <h1 class="text-5xl md:text-6xl font-bold mb-6">Military-Grade Security</h1>
            <p class="text-xl md:text-2xl opacity-95 max-w-2xl mx-auto">Protecting democratic integrity with enterprise-level encryption and authentication</p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <!-- Security Standards -->
        <section class="mb-24">
            <h2 class="text-4xl font-bold mb-12 text-gray-900 dark:text-white">Advanced Encryption Standards</h2>
            <div class="grid md:grid-cols-2 gap-12">
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">🔐</div>
                    <h3 class="text-2xl font-bold mb-4">End-to-End Encryption</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Every vote is encrypted using AES-256 encryption standards before transmission. Our system implements TLS 1.3 for all data in transit, ensuring that votes cannot be intercepted or modified during transmission. Even our servers cannot decrypt your vote without your unique encryption key.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> AES-256 encryption</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> TLS 1.3 protocol</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Perfect forward secrecy</li>
                    </ul>
                </div>
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">🔑</div>
                    <h3 class="text-2xl font-bold mb-4">Two-Factor Authentication</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        User accounts are protected with multi-factor authentication. Voters must verify their identity through email verification and optional authenticator apps. This prevents unauthorized access even if credentials are compromised, ensuring only legitimate voters can cast votes.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Email verification</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> TOTP authenticator support</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Session management</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Database Security -->
        <section class="mb-24">
            <h2 class="text-4xl font-bold mb-12 text-gray-900 dark:text-white">Database & Audit Security</h2>
            <div class="grid md:grid-cols-2 gap-12">
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">📋</div>
                    <h3 class="text-2xl font-bold mb-4">Database Isolation</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Votes are stored in a completely isolated database with restricted access. Only authenticated admin accounts with specific permissions can view election results. The "one person, one vote" principle is enforced at the database level with unique constraints and triggers.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Role-based access control</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Database constraints</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Voter verification</li>
                    </ul>
                </div>
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-red-500 rounded-xl flex items-center justify-center text-white text-xl mb-4">🔍</div>
                    <h3 class="text-2xl font-bold mb-4">Comprehensive Audit Logs</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Every action is logged and timestamped for transparency and accountability. Admins can review audit trails to detect suspicious activities. Immutable logs ensure that security events cannot be tampered with or deleted, providing a permanent record of all system activities.
                    </p>
                    <ul class="space-y-2 text-gray-600 dark:text-gray-400">
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Immutable logs</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Activity timestamps</li>
                        <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Admin review tools</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Compliance & Standards -->
        <section class="bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-2xl p-12 mb-24">
            <h2 class="text-3xl font-bold mb-8">Compliance & Industry Standards</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <h4 class="text-xl font-bold mb-4">Security Standards</h4>
                    <ul class="space-y-2 opacity-90">
                        <li>✓ OWASP Top 10 mitigation</li>
                        <li>✓ NIST Cybersecurity Framework</li>
                        <li>✓ Industry best practices</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xl font-bold mb-4">Data Protection</h4>
                    <ul class="space-y-2 opacity-90">
                        <li>✓ GDPR compliance</li>
                        <li>✓ Data encryption at rest</li>
                        <li>✓ Regular security audits</li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xl font-bold mb-4">Infrastructure</h4>
                    <ul class="space-y-2 opacity-90">
                        <li>✓ DDoS protection</li>
                        <li>✓ Firewall protection</li>
                        <li>✓ 24/7 monitoring</li>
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
