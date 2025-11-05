<!-- Modern Sidebar Navigation -->
<aside class="fixed inset-y-0 left-0 w-64 bg-white dark:bg-slate-900 shadow-2xl z-40 transform transition-transform duration-300 ease-in-out lg:translate-x-0 border-r border-gray-200 dark:border-slate-800" 
       x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
       id="sidebar">
    <!-- Logo Section -->
    <div class="flex items-center justify-between h-16 px-6 border-b border-slate-800 bg-gradient-to-r from-purple-600 to-pink-600">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-lg">
                <i class="fas fa-vote-yea text-purple-600 text-xl"></i>
            </div>
            <span class="text-xl font-bold text-white">Voter's Club</span>
        </a>
        <button @click="sidebarOpen = false" class="lg:hidden text-white hover:text-slate-200">
            <i class="fas fa-times text-xl"></i>
        </button>
    </div>

    <!-- User Profile Section -->
    <div class="p-6 border-b-2 border-purple-300 dark:border-purple-700 bg-gradient-to-br from-purple-100 via-pink-50 to-pink-100 dark:from-purple-900 dark:via-slate-800 dark:to-purple-900 shadow-md hover:shadow-lg transition-all duration-300">
        <div class="flex items-center space-x-4">
            <!-- Avatar -->
            <div class="w-14 h-14 bg-gradient-to-br from-purple-500 via-pink-500 to-rose-500 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-lg flex-shrink-0">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <!-- Info -->
            <div class="flex-1 min-w-0">
                <p class="text-sm font-bold text-gray-900 dark:text-white truncate leading-tight">{{ Auth::user()->name }}</p>
                <p class="text-xs font-medium text-gray-700 dark:text-gray-200 truncate leading-tight mt-0.5">{{ Auth::user()->email }}</p>
                <!-- Role Badge -->
                <span class="inline-flex items-center mt-2 px-3 py-1 text-xs font-bold rounded-full backdrop-blur-sm transition-all duration-200
                    {{ Auth::user()->role === 'admin' 
                        ? 'bg-purple-400/80 dark:bg-purple-600/80 text-gray-900 dark:text-white shadow-sm' 
                        : 'bg-blue-400/80 dark:bg-blue-600/80 text-gray-900 dark:text-white shadow-sm' }}">
                    <i class="fas {{ Auth::user()->role === 'admin' ? 'fa-crown' : 'fa-user' }} mr-1.5"></i>
                    {{ ucfirst(Auth::user()->role) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        @if(Auth::user()->role === 'admin')
            <!-- Admin Navigation -->
            <a href="{{ route('dashboard') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200
                      {{ request()->routeIs('dashboard') 
                         ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-lg' 
                         : 'text-gray-700 dark:text-slate-300 hover:text-gray-900 dark:hover:text-slate-100 hover:bg-gray-100 dark:hover:bg-slate-800/50' }}">
                <i class="fas fa-chart-line w-5 text-center mr-3"></i>
                <span>{{ __('messages.dashboard') }}</span>
            </a>

            <a href="{{ route('elections.index') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200
                      {{ request()->routeIs('elections.index', 'elections.edit', 'elections.show') 
                         ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-lg' 
                         : 'text-gray-700 dark:text-slate-300 hover:text-gray-900 dark:hover:text-slate-100 hover:bg-gray-100 dark:hover:bg-slate-800/50' }}">
                <i class="fas fa-list w-5 text-center mr-3"></i>
                <span>{{ __('messages.manage_elections') }}</span>
            </a>

            <a href="{{ route('elections.create') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200
                      {{ request()->routeIs('elections.create') 
                         ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-lg' 
                         : 'text-gray-700 dark:text-slate-300 hover:text-gray-900 dark:hover:text-slate-100 hover:bg-gray-100 dark:hover:bg-slate-800/50' }}">
                <i class="fas fa-plus-circle w-5 text-center mr-3"></i>
                <span>{{ __('messages.create_election') }}</span>
            </a>

            <a href="{{ route('candidates.index') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200
                      {{ request()->routeIs('candidates.*') 
                         ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-lg' 
                         : 'text-gray-700 dark:text-slate-300 hover:text-gray-900 dark:hover:text-slate-100 hover:bg-gray-100 dark:hover:bg-slate-800/50' }}">
                <i class="fas fa-users w-5 text-center mr-3"></i>
                <span>{{ __('messages.manage_candidates') }}</span>
            </a>

            <a href="{{ route('reports.index') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200
                      {{ request()->routeIs('reports.*') 
                         ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-lg' 
                         : 'text-gray-700 dark:text-slate-300 hover:text-gray-900 dark:hover:text-slate-100 hover:bg-gray-100 dark:hover:bg-slate-800/50' }}">
                <i class="fas fa-eye w-5 text-center mr-3"></i>
                <span>{{ __('messages.view_problems') }}</span>
            </a>

            <a href="{{ route('analytics.index') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200
                      {{ request()->routeIs('analytics.*') 
                         ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-lg' 
                         : 'text-gray-700 dark:text-slate-300 hover:text-gray-900 dark:hover:text-slate-100 hover:bg-gray-100 dark:hover:bg-slate-800/50' }}">
                <i class="fas fa-chart-line w-5 text-center mr-3"></i>
                <span>{{ __('messages.admin_analytics') }}</span>
            </a>

            <a href="{{ route('admin.results.view') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200
                      {{ request()->routeIs('admin.results.*') 
                         ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-lg' 
                         : 'text-gray-700 dark:text-slate-300 hover:text-gray-900 dark:hover:text-slate-100 hover:bg-gray-100 dark:hover:bg-slate-800/50' }}">
                <i class="fas fa-chart-pie w-5 text-center mr-3"></i>
                <span>{{ __('messages.voting_results') }}</span>
            </a>
        @else
            <!-- Voter Navigation -->
            <a href="{{ route('dashboard') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200
                      {{ request()->routeIs('dashboard') 
                         ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-lg' 
                         : 'text-gray-700 dark:text-slate-300 hover:text-gray-900 dark:hover:text-slate-100 hover:bg-gray-100 dark:hover:bg-slate-800/50' }}">
                <i class="fas fa-home w-5 text-center mr-3"></i>
                <span>{{ __('messages.my_dashboard') }}</span>
            </a>

            <a href="{{ route('elections.index') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200
                      {{ request()->routeIs('elections.*') 
                         ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-lg' 
                         : 'text-gray-700 dark:text-slate-300 hover:text-gray-900 dark:hover:text-slate-100 hover:bg-gray-100 dark:hover:bg-slate-800/50' }}">
                <i class="fas fa-vote-yea w-5 text-center mr-3"></i>
                <span>{{ __('messages.active_elections') }}</span>
            </a>

            <a href="{{ route('results.index') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200
                      {{ request()->routeIs('results.*') 
                         ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-lg' 
                         : 'text-gray-700 dark:text-slate-300 hover:text-gray-900 dark:hover:text-slate-100 hover:bg-gray-100 dark:hover:bg-slate-800/50' }}">
                <i class="fas fa-chart-bar w-5 text-center mr-3"></i>
                <span>{{ __('messages.check_results') }}</span>
            </a>

            <a href="{{ route('vote.history') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200
                      {{ request()->routeIs('vote.history') 
                         ? 'bg-gradient-to-r from-blue-600 to-cyan-600 text-white shadow-lg' 
                         : 'text-gray-700 dark:text-slate-300 hover:text-gray-900 dark:hover:text-slate-100 hover:bg-gray-100 dark:hover:bg-slate-800/50' }}">
                <i class="fas fa-history w-5 text-center mr-3"></i>
                <span>{{ __('messages.vote_history') }}</span>
            </a>
        @endif

        <!-- Common Links -->
        @if(Auth::user()->role === 'voter')
            <a href="{{ route('profile.edit') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200
                      {{ request()->routeIs('profile.*') 
                         ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-lg' 
                         : 'text-gray-700 dark:text-slate-300 hover:text-gray-900 dark:hover:text-slate-100 hover:bg-gray-100 dark:hover:bg-slate-800/50' }}">
                <i class="fas fa-user-circle w-5 text-center mr-3"></i>
                <span>{{ __('messages.profile_settings') }}</span>
            </a>

            <a href="{{ route('report.problem') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200
                      {{ request()->routeIs('report.*') 
                         ? 'bg-gradient-to-r from-red-600 to-pink-600 text-white shadow-lg' 
                         : 'text-gray-700 dark:text-slate-300 hover:text-gray-900 dark:hover:text-slate-100 hover:bg-gray-100 dark:hover:bg-slate-800/50' }}">
                <i class="fas fa-exclamation-circle w-5 text-center mr-3"></i>
                <span>{{ __('messages.report_problem') }}</span>
            </a>
        @else
            <a href="{{ route('profile.edit') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200
                      {{ request()->routeIs('profile.*') 
                         ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-lg' 
                         : 'text-gray-700 dark:text-slate-300 hover:text-gray-900 dark:hover:text-slate-100 hover:bg-gray-100 dark:hover:bg-slate-800/50' }}">
                <i class="fas fa-user-circle w-5 text-center mr-3"></i>
                <span>{{ __('messages.profile_settings') }}</span>
            </a>
        @endif

        <div class="pt-4 mt-4 border-t border-gray-200 dark:border-slate-800"></div>

        <!-- Theme & Language Toggle -->
        <div class="px-4 py-3 space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-sm font-medium text-gray-700 dark:text-slate-300">
                    <i class="fas fa-moon mr-2"></i>{{ __('messages.theme') }}
                </span>
                <button id="sidebar-theme-toggle" class="p-2 rounded-lg bg-gray-100 dark:bg-slate-800 hover:bg-gray-200 dark:hover:bg-slate-700 transition-colors">
                    <svg id="sidebar-sun-icon" class="w-4 h-4 text-yellow-400 hidden" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2a1 1 0 011 1v2a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l-2.12-2.12a1 1 0 111.414-1.414l2.12 2.12a1 1 0 11-1.414 1.414zM2.05 6.464a1 1 0 111.414-1.414l2.12 2.12a1 1 0 11-1.414 1.414L2.05 6.464zm9.9 0a1 1 0 011.414 1.414l-2.12 2.12a1 1 0 11-1.414-1.414l2.12-2.12zm0 9.9a1 1 0 011.414-1.414l2.12 2.12a1 1 0 11-1.414 1.414l-2.12-2.12zm-9.9 0a1 1 0 011.414-1.414l2.12 2.12a1 1 0 01-1.414 1.414L2.05 15.464z"/>
                    </svg>
                    <svg id="sidebar-moon-icon" class="w-4 h-4 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
                    </svg>
                </button>
            </div>

            <div>
                <label for="sidebar-language-select" class="text-sm font-medium text-gray-700 dark:text-slate-300 block mb-2">
                    <i class="fas fa-globe mr-2"></i>{{ __('messages.language') }}
                </label>
                <select id="sidebar-language-select" 
                        class="w-full px-3 py-2 text-xs font-medium text-gray-900 dark:text-slate-100 bg-white dark:bg-slate-800 border border-gray-300 dark:border-slate-700 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-opacity duration-200 hover:bg-gray-50 dark:hover:bg-slate-700"
                        title="Switch application language">
                    <option value="en">🇬🇧 English</option>
                    <option value="hi">🇮🇳 हिन्दी</option>
                    <option value="bn">🇧🇩 বাংলা</option>
                </select>
            </div>
        </div>

        <!-- Logout Button -->
        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button type="submit" class="w-full flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20">
                <i class="fas fa-sign-out-alt w-5 text-center mr-3"></i>
                <span>{{ __('messages.logout') }}</span>
            </button>
        </form>
    </nav>

    <!-- Footer -->
    <div class="p-4 border-t border-gray-200 dark:border-slate-800">
        <p class="text-xs text-center text-gray-600 dark:text-slate-400">
            &copy; {{ date('Y') }} Voter's Club<br>
            <span class="text-xs">v1.0.0</span>
        </p>
    </div>
</aside>

<!-- Overlay for mobile -->
<div x-show="sidebarOpen" 
     @click="sidebarOpen = false"
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 bg-black bg-opacity-50 z-30 lg:hidden"
     style="display: none;"></div>

<script>
    // Sync sidebar theme toggle with main theme
    document.addEventListener('DOMContentLoaded', function() {
        const sidebarThemeToggle = document.getElementById('sidebar-theme-toggle');
        const sidebarSunIcon = document.getElementById('sidebar-sun-icon');
        const sidebarMoonIcon = document.getElementById('sidebar-moon-icon');
        const htmlRoot = document.documentElement;

        function updateSidebarThemeIcons() {
            const isDark = htmlRoot.classList.contains('dark');
            if (isDark) {
                sidebarSunIcon?.classList.remove('hidden');
                sidebarMoonIcon?.classList.add('hidden');
            } else {
                sidebarSunIcon?.classList.add('hidden');
                sidebarMoonIcon?.classList.remove('hidden');
            }
        }

        if (sidebarThemeToggle) {
            sidebarThemeToggle.addEventListener('click', () => {
                htmlRoot.classList.toggle('dark');
                const isDark = htmlRoot.classList.contains('dark');
                localStorage.setItem('theme', isDark ? 'dark' : 'light');
                updateSidebarThemeIcons();
            });
            updateSidebarThemeIcons();
        }
    });
</script>