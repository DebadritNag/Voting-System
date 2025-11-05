<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voter's Club - Secure. Transparent. Digital Democracy.</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- AOS Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            position: relative;
            overflow: hidden;
        }
        .hero-gradient::before {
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
        .hero-gradient::after {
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
        .feature-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(0,0,0,0.05);
            position: relative;
            overflow: hidden;
        }
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s ease;
        }
        .feature-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.15);
            border-color: #667eea;
        }
        .feature-card:hover::before {
            left: 100%;
        }
        .gradient-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transform: perspective(1000px) rotateX(0deg);
            transition: transform 0.4s ease;
        }
        .stat-card:hover {
            transform: perspective(1000px) rotateX(5deg) translateY(-5px);
        }
        .step-number {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }
        .nav-link-hover {
            position: relative;
            transition: color 0.3s ease;
        }
        .nav-link-hover::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #667eea;
            transition: width 0.3s ease;
        }
        .nav-link-hover:hover::after {
            width: 100%;
        }
        .dark .feature-card {
            border-color: rgba(255,255,255,0.1);
        }
        .dark .feature-card:hover {
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.25);
        }
    </style>
</head>
<body class="bg-white dark:bg-gray-900" id="app">
    <!-- Navigation -->
    <nav class="bg-white dark:bg-gray-800 shadow-lg sticky top-0 z-40 backdrop-blur-md bg-opacity-95 dark:bg-opacity-95">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-lg">V</span>
                    </div>
                    <h1 class="text-2xl font-bold gradient-text">Voter's Club</h1>
                </div>
                <div class="hidden md:flex items-center gap-6">
                    <a href="#features" class="nav-link-hover text-gray-700 dark:text-gray-300 font-medium">Features</a>
                    <a href="#about" class="nav-link-hover text-gray-700 dark:text-gray-300 font-medium">About Us</a>
                    <a href="#how" class="nav-link-hover text-gray-700 dark:text-gray-300 font-medium">How It Works</a>
                </div>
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

                    @auth
                        <a href="{{ route('dashboard') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 font-medium">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 font-medium">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 font-medium transition-colors">Login</a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-6 py-2 rounded-lg hover:shadow-lg transform hover:scale-105 transition-all font-medium">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-gradient text-white py-32 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="mb-6" data-aos="fade-down">
                <span class="inline-block bg-white bg-opacity-20 backdrop-blur-md text-white px-4 py-2 rounded-full text-sm font-semibold mb-6">✨ {{ __('messages.welcome') }} to Digital Democracy</span>
            </div>
            <h2 class="text-6xl md:text-7xl font-bold mb-6 leading-tight" data-aos="fade-up">{{ __('messages.tagline') }}</h2>
            <p class="text-xl md:text-2xl mb-10 opacity-95 max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="100">{{ __('messages.features_desc') }}</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center" data-aos="fade-up" data-aos-delay="200">
                @guest
                    <a href="{{ route('register') }}" class="inline-block bg-white text-purple-600 px-8 py-4 rounded-lg font-bold text-lg hover:shadow-2xl transform hover:scale-105 transition-all duration-300">{{ __('messages.get_started') }}</a>
                    <a href="{{ route('login') }}" class="inline-block border-2 border-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-white hover:text-purple-600 transition-all duration-300">{{ __('messages.login') }}</a>
                @endguest
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-block bg-white text-purple-600 px-8 py-4 rounded-lg font-bold text-lg hover:shadow-2xl transform hover:scale-105 transition-all duration-300">{{ __('messages.dashboard') }}</a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-16 bg-white dark:bg-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="stat-card rounded-2xl text-white p-8 text-center" data-aos="fade-up">
                    <div class="text-5xl font-bold mb-2">100%</div>
                    <p class="text-xl opacity-90">Secure & Encrypted</p>
                </div>
                <div class="stat-card rounded-2xl text-white p-8 text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-5xl font-bold mb-2">Real-time</div>
                    <p class="text-xl opacity-90">Live Results & Updates</p>
                </div>
                <div class="stat-card rounded-2xl text-white p-8 text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-5xl font-bold mb-2">1M+</div>
                    <p class="text-xl opacity-90">Transparent Votes</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-24 bg-gray-50 dark:bg-gray-900" id="features">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <h3 class="text-5xl font-bold mb-4 text-gray-900 dark:text-white">{{ __('messages.features_heading') }}<br><span class="gradient-text">{{ __('messages.features') }}</span></h3>
                <p class="text-xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">{{ __('messages.features_desc') }}</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-2xl mb-6">🔒</div>
                    <h4 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">{{ __('messages.security') }}</h4>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">{{ __('messages.security_desc') }}</p>
                    <a href="{{ route('features.show', 'security') }}" class="text-purple-600 dark:text-purple-400 font-semibold hover:text-pink-600">{{ __('messages.learn_more') }} →</a>
                </div>
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-2xl mb-6">📊</div>
                    <h4 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">{{ __('messages.analytics') }}</h4>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">{{ __('messages.analytics_desc') }}</p>
                    <a href="{{ route('features.show', 'analytics') }}" class="text-purple-600 dark:text-purple-400 font-semibold hover:text-pink-600">{{ __('messages.learn_more') }} →</a>
                </div>
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-2xl mb-6">📈</div>
                    <h4 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">{{ __('messages.insights') }}</h4>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">{{ __('messages.insights_desc') }}</p>
                    <a href="{{ route('features.show', 'insights') }}" class="text-purple-600 dark:text-purple-400 font-semibold hover:text-pink-600">{{ __('messages.learn_more') }} →</a>
                </div>
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-2xl mb-6">🌐</div>
                    <h4 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">{{ __('messages.multilingual') }}</h4>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">{{ __('messages.multilingual_desc') }}</p>
                    <a href="{{ route('features.show', 'multilingual') }}" class="text-purple-600 dark:text-purple-400 font-semibold hover:text-pink-600">{{ __('messages.learn_more') }} →</a>
                </div>
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl" data-aos="fade-up" data-aos-delay="500">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-2xl mb-6">🌙</div>
                    <h4 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">{{ __('messages.dark_mode') }}</h4>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">{{ __('messages.dark_mode_desc') }}</p>
                    <a href="{{ route('features.show', 'themes') }}" class="text-purple-600 dark:text-purple-400 font-semibold hover:text-pink-600">{{ __('messages.learn_more') }} →</a>
                </div>
                <div class="feature-card bg-white dark:bg-gray-800 p-8 rounded-2xl" data-aos="fade-up" data-aos-delay="600">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center text-white text-2xl mb-6">💬</div>
                    <h4 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">{{ __('messages.ai_assistant') }}</h4>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">{{ __('messages.ai_assistant_desc') }}</p>
                    <a href="{{ route('features.show', 'assistant') }}" class="text-purple-600 dark:text-purple-400 font-semibold hover:text-pink-600">{{ __('messages.learn_more') }} →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Us Section -->
    <section class="py-24 bg-gradient-to-r from-purple-50 to-pink-50 dark:from-gray-800 dark:to-gray-900" id="about">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <h3 class="text-5xl font-bold mb-4 text-gray-900 dark:text-white">{{ __('messages.about_heading') }}<br><span class="gradient-text">{{ __('messages.about_subheading') }}</span></h3>
                <p class="text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto">{{ __('messages.about_intro') }}</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-16">
                <!-- About Content -->
                <div data-aos="fade-right">
                    <h4 class="text-3xl font-bold mb-6 text-gray-900 dark:text-white">{{ __('messages.our_mission') }}</h4>
                    <p class="text-lg text-gray-600 dark:text-gray-400 mb-4">{{ __('messages.mission_text') }}</p>
                    
                    <h4 class="text-3xl font-bold mb-6 mt-8 text-gray-900 dark:text-white">{{ __('messages.why_choose_us') }}</h4>
                    <ul class="space-y-4 text-gray-600 dark:text-gray-400">
                        <li class="flex items-start gap-3">
                            <span class="text-purple-600 dark:text-purple-400 font-bold text-xl mt-1">✓</span>
                            <span><strong>{{ __('messages.bank_security') }}:</strong> {{ __('messages.bank_security_desc') }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-purple-600 dark:text-purple-400 font-bold text-xl mt-1">✓</span>
                            <span><strong>{{ __('messages.complete_transparency') }}:</strong> {{ __('messages.complete_transparency_desc') }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-purple-600 dark:text-purple-400 font-bold text-xl mt-1">✓</span>
                            <span><strong>{{ __('messages.multilingual_support') }}:</strong> {{ __('messages.multilingual_support_desc') }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="text-purple-600 dark:text-purple-400 font-bold text-xl mt-1">✓</span>
                            <span><strong>{{ __('messages.easy_to_use') }}:</strong> {{ __('messages.easy_to_use_desc') }}</span>
                        </li>
                    </ul>
                </div>

                <!-- About Image/Stats -->
                <div data-aos="fade-left" class="bg-white dark:bg-gray-800 p-10 rounded-2xl shadow-xl">
                    <div class="grid grid-cols-2 gap-6 mb-8">
                        <div class="text-center border-b-2 border-purple-200 dark:border-purple-900 pb-6">
                            <div class="text-4xl font-bold text-purple-600 dark:text-purple-400 mb-2">50+</div>
                            <p class="text-gray-600 dark:text-gray-400">{{ __('messages.stats_organizations') }}</p>
                        </div>
                        <div class="text-center border-b-2 border-pink-200 dark:border-pink-900 pb-6">
                            <div class="text-4xl font-bold text-pink-600 dark:text-pink-400 mb-2">100K+</div>
                            <p class="text-gray-600 dark:text-gray-400">{{ __('messages.stats_votes') }}</p>
                        </div>
                        <div class="text-center border-r-2 border-blue-200 dark:border-blue-900 pr-6">
                            <div class="text-4xl font-bold text-blue-600 dark:text-blue-400 mb-2">3</div>
                            <p class="text-gray-600 dark:text-gray-400">{{ __('messages.stats_languages') }}</p>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-green-600 dark:text-green-400 mb-2">99.9%</div>
                            <p class="text-gray-600 dark:text-gray-400">{{ __('messages.stats_uptime') }}</p>
                        </div>
                    </div>
                    <div class="bg-pink-50 dark:bg-pink-900/40 p-6 rounded-xl border border-pink-200 dark:border-pink-700/50">
                        <p class="text-pink-900 dark:text-pink-100 font-semibold">✨ {{ __('messages.trusted_by') }}</p>
                    </div>
                </div>
            </div>

            <!-- Core Values -->
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-12 mb-16" data-aos="fade-up">
                <h4 class="text-3xl font-bold mb-10 text-center text-gray-900 dark:text-white">{{ __('messages.our_core_values') }}</h4>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white text-3xl mx-auto mb-4">🔐</div>
                        <h5 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">{{ __('messages.security_value') }}</h5>
                        <p class="text-gray-600 dark:text-gray-400">{{ __('messages.security_value_desc') }}</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white text-3xl mx-auto mb-4">👁️</div>
                        <h5 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">{{ __('messages.transparency_value') }}</h5>
                        <p class="text-gray-600 dark:text-gray-400">{{ __('messages.transparency_value_desc') }}</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-blue-500 rounded-full flex items-center justify-center text-white text-3xl mx-auto mb-4">♿</div>
                        <h5 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">{{ __('messages.accessibility_value') }}</h5>
                        <p class="text-gray-600 dark:text-gray-400">{{ __('messages.accessibility_value_desc') }}</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-pink-500 to-red-500 rounded-full flex items-center justify-center text-white text-3xl mx-auto mb-4">💪</div>
                        <h5 class="text-xl font-bold mb-2 text-gray-900 dark:text-white">{{ __('messages.reliability_value') }}</h5>
                        <p class="text-gray-600 dark:text-gray-400">{{ __('messages.reliability_value_desc') }}</p>
                    </div>
                </div>
            </div>

            <!-- CTA for About -->
            <div class="text-center" data-aos="fade-up">
                <h4 class="text-2xl font-bold mb-6 text-gray-900 dark:text-white">{{ __('messages.ready_transform') }}</h4>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    @guest
                        <a href="{{ route('register') }}" class="inline-block bg-gradient-to-r from-purple-600 to-pink-600 text-white px-8 py-3 rounded-lg font-bold hover:shadow-lg transform hover:scale-105 transition-all">{{ __('messages.get_started') }}</a>
                        <a href="#features" class="inline-block border-2 border-purple-600 text-purple-600 dark:text-purple-400 px-8 py-3 rounded-lg font-bold hover:bg-purple-50 dark:hover:bg-gray-700 transition-all">{{ __('messages.learn_more') }}</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="inline-block bg-gradient-to-r from-purple-600 to-pink-600 text-white px-8 py-3 rounded-lg font-bold hover:shadow-lg transform hover:scale-105 transition-all">{{ __('messages.go_to_dashboard') }}</a>
                    @endguest
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-24 bg-white dark:bg-gray-800" id="how">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <h3 class="text-5xl font-bold mb-4 text-gray-900 dark:text-white">{{ __('messages.process_heading') }}<br><span class="gradient-text">{{ __('messages.features') }}</span></h3>
                <p class="text-xl text-gray-600 dark:text-gray-400">{{ __('messages.process_desc') }}</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center relative" data-aos="fade-up" data-aos-delay="100">
                    <div class="step-number inline-flex items-center justify-center w-20 h-20 rounded-full text-white text-2xl font-bold mb-6">1</div>
                    <h4 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">{{ __('messages.step_register') }}</h4>
                    <p class="text-gray-600 dark:text-gray-400">{{ __('messages.step_register_desc') }}</p>
                </div>
                <div class="text-center relative" data-aos="fade-up" data-aos-delay="200">
                    <div class="step-number inline-flex items-center justify-center w-20 h-20 rounded-full text-white text-2xl font-bold mb-6">2</div>
                    <h4 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">{{ __('messages.step_explore') }}</h4>
                    <p class="text-gray-600 dark:text-gray-400">{{ __('messages.step_explore_desc') }}</p>
                </div>
                <div class="text-center relative" data-aos="fade-up" data-aos-delay="300">
                    <div class="step-number inline-flex items-center justify-center w-20 h-20 rounded-full text-white text-2xl font-bold mb-6">3</div>
                    <h4 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">{{ __('messages.step_vote') }}</h4>
                    <p class="text-gray-600 dark:text-gray-400">{{ __('messages.step_vote_desc') }}</p>
                </div>
                <div class="text-center relative" data-aos="fade-up" data-aos-delay="400">
                    <div class="step-number inline-flex items-center justify-center w-20 h-20 rounded-full text-white text-2xl font-bold mb-6">4</div>
                    <h4 class="text-2xl font-bold mb-3 text-gray-900 dark:text-white">{{ __('messages.step_track') }}</h4>
                    <p class="text-gray-600 dark:text-gray-400">{{ __('messages.step_track_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="hero-gradient text-white py-24 relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h3 class="text-5xl font-bold mb-6" data-aos="fade-up">{{ __('messages.cta_heading') }}</h3>
            <p class="text-2xl mb-10 opacity-95" data-aos="fade-up" data-aos-delay="100">{{ __('messages.cta_desc') }}</p>
            @guest
                <a href="{{ route('register') }}" class="inline-block bg-white text-purple-600 px-10 py-4 rounded-lg font-bold text-lg hover:shadow-2xl transform hover:scale-105 transition-all duration-300" data-aos="fade-up" data-aos-delay="200">{{ __('messages.cta_button') }}</a>
            @endguest
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg"></div>
                        <h4 class="font-bold text-lg">Voter's Club</h4>
                    </div>
                    <p class="text-gray-400">Secure, transparent online voting platform for modern democracy.</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4 text-lg">Product</h4>
                    <ul class="text-gray-400 space-y-2">
                        <li><a href="#" class="hover:text-white transition">Features</a></li>
                        <li><a href="#" class="hover:text-white transition">Security</a></li>
                        <li><a href="#" class="hover:text-white transition">Pricing</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4 text-lg">Support</h4>
                    <ul class="text-gray-400 space-y-2">
                        <li><a href="#" class="hover:text-white transition">Documentation</a></li>
                        <li><a href="#" class="hover:text-white transition">Contact Support</a></li>
                        <li><a href="#" class="hover:text-white transition">Report Issue</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4 text-lg">Legal</h4>
                    <ul class="text-gray-400 space-y-2">
                        <li><a href="#" class="hover:text-white transition">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white transition">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-white transition">Security Policy</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                <p>&copy; 2025 Voter's Club. Secure. Transparent. Democratic. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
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

    // Language Toggle Handler
    (function() {
        function initLanguageSelect() {
            const languageSelect = document.getElementById('language-select');
            if (!languageSelect) {
                return;
            }
            
            // Prevent duplicate initialization
            if (languageSelect.dataset.initialized === 'true') {
                return;
            }
            languageSelect.dataset.initialized = 'true';
            
            // Get current locale from HTML lang attribute
            const currentLocale = (document.documentElement.lang || 'en').split('-')[0];
            languageSelect.value = currentLocale;
            
            // Handle language change
            languageSelect.addEventListener('change', function(e) {
                const selectedLocale = e.target.value;
                
                // Validate locale
                if (!['en', 'hi', 'bn'].includes(selectedLocale)) {
                    languageSelect.value = currentLocale;
                    return;
                }
                
                // Skip if same language
                if (selectedLocale === currentLocale) {
                    return;
                }
                
                // Show visual feedback
                languageSelect.disabled = true;
                languageSelect.style.opacity = '0.6';
                
                // Redirect using Laravel route
                window.location.href = '{{ url("/locale") }}/' + selectedLocale;
            });
        }
        
        // Initialize immediately if DOM ready, otherwise wait
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initLanguageSelect);
        } else {
            initLanguageSelect();
        }
    })();

    // Initialize AOS
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
    }
</script>
