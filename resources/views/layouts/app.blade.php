<!DOCTYPE html>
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

        <!-- TailwindCSS CDN -->
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

        <!-- Font Awesome Icons -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

        <!-- SweetAlert2 -->
        <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <!-- AOS Library -->
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

        <!-- Custom Styles -->
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Alpine.js -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        
        <!-- Alpine.js Cloak Style -->
        <style>
            [x-cloak] { display: none !important; }
        </style>
        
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
    </head>
    <body class="font-sans antialiased bg-gradient-to-br from-[#1a1a2e] via-[#2a145a] to-[#0f172a] dark:bg-gradient-to-br dark:from-[#1a1a2e] dark:via-[#2a145a] dark:to-[#0f172a] text-slate-100 dark:text-slate-100" id="app" x-data="{ sidebarOpen: false }">
        <!-- Sidebar -->
        <x-sidebar />

        <!-- Main Content with Sidebar Offset -->
        <div class="lg:ml-64 min-h-screen bg-gradient-to-br from-[#1a1a2e] via-[#2a145a] to-[#0f172a] dark:bg-gradient-to-br dark:from-[#1a1a2e] dark:via-[#2a145a] dark:to-[#0f172a]">
            <!-- Top Navigation Bar -->
            <header class="bg-gradient-to-r from-purple-600 to-pink-600 shadow-lg border-b border-slate-800 dark:border-slate-800 sticky top-0 z-20">
                <div class="px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center h-16">
                        <!-- Mobile Menu Button -->
                        <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-white hover:text-slate-100">
                            <i class="fas fa-bars text-xl"></i>
                        </button>

                        <!-- Page Title (from slot) -->
                        <div class="flex-1">
                            @yield('header')
                        </div>

                        <!-- Quick Actions -->
                        <div class="flex items-center space-x-4">
                            <!-- Theme Toggle -->
                            <button id="theme-toggle-top" class="p-2 rounded-lg text-white hover:bg-white hover:bg-opacity-20 transition-colors">
                                <i id="theme-icon-top" class="fas fa-moon"></i>
                            </button>
                            
                            <!-- User Dropdown -->
                            <div class="relative group hidden sm:block">
                                <button class="flex items-center space-x-2 px-3 py-2 rounded-lg text-white hover:bg-white hover:bg-opacity-20 transition-colors">
                                    <div class="w-8 h-8 bg-white bg-opacity-20 rounded-full flex items-center justify-center font-bold text-sm">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>
                                    <span class="text-sm font-medium hidden md:inline">{{ Auth::user()->name }}</span>
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>

                                <!-- Dropdown Menu -->
                                <div class="hidden group-hover:block absolute right-0 mt-0 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 z-50">
                                    <div class="px-4 py-3 border-b border-gray-200 dark:border-gray-700">
                                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ Auth::user()->name }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</p>
                                        <span class="inline-block mt-2 px-2 py-1 text-xs font-semibold rounded-full {{ Auth::user()->role === 'admin' ? 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200' : 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' }}">
                                            {{ ucfirst(Auth::user()->role) }}
                                        </span>
                                    </div>

                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                                        <i class="fas fa-user-circle mr-2"></i>Profile
                                    </a>

                                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-4 sm:p-6 lg:p-8 bg-gradient-to-br from-[#1a1a2e] via-[#2a145a] to-[#0f172a] dark:bg-gradient-to-br dark:from-[#1a1a2e] dark:via-[#2a145a] dark:to-[#0f172a] min-h-screen">
                @yield('content')
            </main>
        </div>

        <!-- E-Vortex AI Chat Widget -->
        <div id="vibe-coder-widget" class="fixed bottom-6 right-6 w-96 max-w-[calc(100vw-2rem)] bg-slate-900 dark:bg-slate-900 rounded-xl shadow-2xl flex-col hidden border border-slate-800" style="height: 500px; z-index: 9999;">
            <div class="bg-gradient-to-r from-purple-600 to-pink-600 text-white p-4 rounded-t-xl flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <i class="fas fa-robot text-2xl"></i>
                    <div>
                        <h3 class="font-bold text-sm">E-Vortex AI</h3>
                        <p class="text-xs opacity-90">Election Assistant</p>
                    </div>
                </div>
                <button id="close-chat" class="text-white hover:bg-white hover:bg-opacity-20 w-8 h-8 rounded-full transition-all flex items-center justify-center">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-3 bg-slate-950 dark:bg-slate-950">
                <!-- Welcome Message -->
                <div class="text-left">
                    <div class="bg-slate-800 dark:bg-slate-800 border border-slate-700 rounded-lg px-4 py-3 inline-block text-sm max-w-xs shadow-sm">
                        <div class="flex items-start gap-2">
                            <i class="fas fa-robot text-purple-500 mt-1"></i>
                            <div>
                                <p class="font-semibold text-slate-100 dark:text-slate-100 mb-1">👋 Hi! I'm E-Vortex AI!</p>
                                <p class="text-slate-400 dark:text-slate-400 text-xs">Ask me anything about voting, elections, registration, or technical support!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <form id="chat-form" class="border-t border-slate-700 dark:border-slate-700 p-4 bg-slate-900 dark:bg-slate-900 rounded-b-xl">
                <div class="flex gap-2">
                    <input 
                        type="text" 
                        id="chat-input" 
                        placeholder="Type your question here..." 
                        class="flex-1 border border-slate-700 dark:border-slate-700 bg-slate-800 dark:bg-slate-800 text-slate-100 dark:text-slate-100 placeholder-slate-500 dark:placeholder-slate-500 rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent" 
                        required
                    >
                    <button type="submit" class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-5 py-2 rounded-lg text-sm font-semibold hover:shadow-lg hover:from-purple-700 hover:to-pink-700 transition-all flex items-center gap-2">
                        <i class="fas fa-paper-plane"></i>
                        Send
                    </button>
                </div>
            </form>
        </div>

        <!-- Chat Bubble Button -->
        <button id="vibe-coder-btn" class="fixed bottom-6 right-6 w-16 h-16 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-full shadow-2xl hover:shadow-pink-500/50 hover:scale-110 hover:from-purple-700 hover:to-pink-700 flex items-center justify-center text-3xl transition-all duration-300 animate-bounce" style="z-index: 9999;">
            <i class="fas fa-robot"></i>
        </button>

    </body>
    
    <!-- Theme Toggle Handler -->
    <script>
        (function() {
            const htmlRoot = document.documentElement;
            const themeToggleTop = document.getElementById('theme-toggle-top');
            const themeIconTop = document.getElementById('theme-icon-top');

            function updateThemeIcon() {
                const isDark = htmlRoot.classList.contains('dark');
                if (themeIconTop) {
                    themeIconTop.className = isDark ? 'fas fa-sun' : 'fas fa-moon';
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
                updateThemeIcon();
            }

            if (themeToggleTop) {
                themeToggleTop.addEventListener('click', () => {
                    htmlRoot.classList.toggle('dark');
                    const isDark = htmlRoot.classList.contains('dark');
                    localStorage.setItem('theme', isDark ? 'dark' : 'light');
                    updateThemeIcon();
                    // Trigger sidebar icon update if exists
                    window.dispatchEvent(new Event('themeChanged'));
                });
                
                // Initialize on page load
                initTheme();
            }
        })();
    </script>
    
    <!-- Language Toggle Handler -->
    <script>
        (function() {
            const ALLOWED_LOCALES = ['en', 'hi', 'bn'];
            const DEFAULT_LOCALE = 'en';
            
            function getCurrentLocale() {
                const htmlLang = document.documentElement.lang || DEFAULT_LOCALE;
                const locale = htmlLang.split('-')[0];
                return ALLOWED_LOCALES.includes(locale) ? locale : DEFAULT_LOCALE;
            }
            
            function initLanguageSelector() {
                const languageSelect = document.getElementById('sidebar-language-select');
                if (!languageSelect) return;
                
                // Prevent duplicate initialization
                if (languageSelect.dataset.initialized === 'true') return;
                languageSelect.dataset.initialized = 'true';
                
                const currentLocale = getCurrentLocale();
                
                // Set current locale in dropdown
                try {
                    languageSelect.value = currentLocale;
                } catch (e) {
                    languageSelect.value = DEFAULT_LOCALE;
                }
                
                // Handle language change
                languageSelect.addEventListener('change', function(e) {
                    const selectedLocale = e.target.value;
                    
                    // Validate selected locale
                    if (!ALLOWED_LOCALES.includes(selectedLocale)) {
                        languageSelect.value = currentLocale;
                        return;
                    }
                    
                    // Skip if selecting same language
                    if (selectedLocale === currentLocale) return;
                    
                    // Show visual feedback
                    languageSelect.disabled = true;
                    languageSelect.style.opacity = '0.6';
                    
                    // Redirect using Laravel route
                    window.location.href = '{{ url("/locale") }}/' + selectedLocale;
                });
            }
            
            // Initialize immediately if DOM ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initLanguageSelector);
            } else {
                initLanguageSelector();
            }
        })();
    </script>
    
    <!-- E-Vortex AI Chat Handler -->
    <script>
        // Helper function to escape HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        (function() {
            const vibeCoder = document.getElementById('vibe-coder-btn');
            const chatWidget = document.getElementById('vibe-coder-widget');
            const closeChat = document.getElementById('close-chat');
            const chatForm = document.getElementById('chat-form');
            const chatInput = document.getElementById('chat-input');
            const chatMessages = document.getElementById('chat-messages');

            if (vibeCoder) {
                vibeCoder.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    if (chatWidget) {
                        chatWidget.style.display = 'flex';
                        chatWidget.classList.remove('hidden');
                    }
                    if (vibeCoder) {
                        vibeCoder.style.display = 'none';
                    }
                    
                    // Focus on input
                    setTimeout(() => {
                        chatInput?.focus();
                    }, 100);
                });
            }

            if (closeChat) {
                closeChat.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    if (chatWidget) {
                        chatWidget.style.display = 'none';
                        chatWidget.classList.add('hidden');
                    }
                    if (vibeCoder) {
                        vibeCoder.style.display = 'flex';
                    }
                });
            }

            if (chatForm) {
                chatForm.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    const message = chatInput?.value || '';
                    if (!message) return;

                    // Display user message
                    const userMsg = document.createElement('div');
                    userMsg.className = 'text-right';
                    userMsg.innerHTML = `<div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg px-4 py-2 inline-block text-sm max-w-xs shadow-md">${escapeHtml(message)}</div>`;
                    chatMessages?.appendChild(userMsg);

                    chatInput.value = '';
                    chatMessages.scrollTop = chatMessages.scrollHeight;

                    // Show typing indicator
                    const typingDiv = document.createElement('div');
                    typingDiv.className = 'text-left typing-indicator';
                    typingDiv.innerHTML = `<div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg px-4 py-3 inline-block text-sm"><i class="fas fa-robot text-blue-600 mr-2"></i><span class="text-gray-500">Typing...</span></div>`;
                    chatMessages?.appendChild(typingDiv);
                    chatMessages.scrollTop = chatMessages.scrollHeight;

                    try {
                        const response = await fetch('{{ route("chat.send") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ message })
                        });

                        const data = await response.json();
                        
                        // Remove typing indicator
                        typingDiv.remove();
                        
                        // Display bot response
                        const botMsg = document.createElement('div');
                        botMsg.className = 'text-left';
                        const formattedResponse = data.response.replace(/\n/g, '<br>');
                        botMsg.innerHTML = `<div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg px-4 py-3 inline-block text-sm max-w-xs shadow-sm"><div class="flex items-start gap-2"><i class="fas fa-robot text-blue-600 mt-1 flex-shrink-0"></i><div class="text-gray-800 dark:text-gray-200">${formattedResponse}</div></div></div>`;
                        chatMessages?.appendChild(botMsg);
                        chatMessages.scrollTop = chatMessages.scrollHeight;
                    } catch (error) {
                        console.error('Error sending message:', error);
                        typingDiv.remove();
                        const errorMsg = document.createElement('div');
                        errorMsg.className = 'text-left';
                        errorMsg.innerHTML = `<div class="bg-red-100 dark:bg-red-900 border border-red-300 dark:border-red-700 rounded-lg px-4 py-3 inline-block text-sm max-w-xs"><i class="fas fa-exclamation-triangle text-red-600 mr-2"></i><span class="text-red-800 dark:text-red-200">Sorry, I couldn't process that. Please try again.</span></div>`;
                        chatMessages?.appendChild(errorMsg);
                        chatMessages.scrollTop = chatMessages.scrollHeight;
                    }
                });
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
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
