# Theme-Aware Component Examples for Voter's Club

## 🎨 Design Tokens Reference

```php
// Card Backgrounds
bg-white dark:bg-gray-800

// Card Borders
border-gray-200 dark:border-gray-700

// Headings
text-gray-900 dark:text-gray-100 font-semibold

// Labels & Metadata
text-gray-600 dark:text-gray-300 text-sm

// Status Tags
Active: bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
Upcoming: bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
Closed: bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200

// Buttons
Primary: bg-indigo-600 hover:bg-indigo-700 text-white
Secondary: bg-gray-500 hover:bg-gray-600 text-white dark:bg-gray-700 dark:hover:bg-gray-600

// Inputs
bg-gray-50 dark:bg-gray-900 border-gray-300 dark:border-gray-700 
text-gray-800 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500
```

---

## 📋 1. Active Election Card (elections/index.blade.php)

```blade
@foreach($elections as $election)
    @php
        $displayStatus = $election->getDisplayStatus();
        $gradientClass = match($displayStatus) {
            'Upcoming' => 'bg-gradient-to-br from-yellow-500 to-orange-600',
            'Active' => 'bg-gradient-to-br from-blue-500 to-blue-600',
            default => 'bg-gradient-to-br from-gray-400 to-gray-500'
        };
        $badgeClass = match($displayStatus) {
            'Upcoming' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
            'Active' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
            default => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'
        };
        $badgeText = match($displayStatus) {
            'Upcoming' => '⏰ Upcoming',
            'Active' => '🟢 Active',
            default => '🔴 Closed'
        };
        $viewButtonClass = match($displayStatus) {
            'Upcoming' => 'from-yellow-600 to-orange-600',
            'Active' => 'from-blue-600 to-blue-700',
            default => 'from-gray-500 to-gray-600'
        };
    @endphp
    
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md dark:shadow-none hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-200 dark:border-gray-700 group">
        <!-- Card Header with Gradient -->
        <div class="h-32 {{ $gradientClass }} relative overflow-hidden">
            <div class="absolute inset-0 opacity-20 group-hover:opacity-30 transition-opacity" 
                 style="background: radial-gradient(circle at 30% 70%, rgba(255,255,255,0.5), transparent 50%)"></div>
            
            <!-- Status Badge -->
            <div class="absolute top-4 right-4">
                <span class="px-3 py-1 rounded-full text-xs font-bold shadow-lg {{ $badgeClass }} transition-colors duration-300">
                    {{ $badgeText }}
                </span>
            </div>
        </div>

        <!-- Card Body -->
        <div class="p-6 -mt-8 relative z-10">
            <div class="mb-4">
                <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2 line-clamp-2 transition-colors duration-300">
                    {{ $election->title }}
                </h3>
                <p class="text-sm text-gray-600 dark:text-gray-300 line-clamp-2 transition-colors duration-300">
                    {{ $election->description }}
                </p>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-2 gap-4 mb-6 pt-4 border-t border-gray-200 dark:border-gray-700 transition-colors duration-300">
                <div class="text-center">
                    <div class="text-2xl font-bold text-purple-600 dark:text-purple-400 transition-colors duration-300">
                        {{ $election->candidates->count() }}
                    </div>
                    <div class="text-xs text-gray-600 dark:text-gray-400 mt-1 font-medium transition-colors duration-300">
                        <i class="fas fa-users mr-1"></i>Candidates
                    </div>
                </div>
                <div class="text-center">
                    <div class="text-2xl font-bold text-blue-600 dark:text-blue-400 transition-colors duration-300">
                        {{ $election->votes_count }}
                    </div>
                    <div class="text-xs text-gray-600 dark:text-gray-400 mt-1 font-medium transition-colors duration-300">
                        <i class="fas fa-check-circle mr-1"></i>Votes Cast
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-2">
                <a href="{{ route('elections.show', $election) }}" 
                   class="flex-1 text-center bg-gradient-to-r {{ $viewButtonClass }} text-white px-4 py-3 rounded-lg font-semibold hover:shadow-lg transform hover:scale-105 transition-all duration-300">
                    <i class="fas fa-eye mr-2"></i>View
                </a>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('elections.edit', $election) }}" 
                       class="flex-1 text-center bg-gradient-to-r from-purple-600 to-pink-600 text-white px-4 py-3 rounded-lg font-semibold hover:shadow-lg transform hover:scale-105 transition-all duration-300">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                @endif
            </div>
        </div>
    </div>
@endforeach
```

---

## 📊 2. Manage Elections Table (Admin View)

```blade
<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-md dark:shadow-none sm:rounded-lg border border-gray-200 dark:border-gray-700 transition-colors duration-300">
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 transition-colors duration-300">
                <i class="fas fa-vote-yea text-purple-600 dark:text-purple-400 mr-2"></i>Manage Elections
            </h2>
            <a href="{{ route('elections.create') }}" 
               class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transform hover:scale-105 transition-all duration-300">
                <i class="fas fa-plus-circle mr-2"></i>Create Election
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider transition-colors duration-300">
                            Title
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider transition-colors duration-300">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider transition-colors duration-300">
                            Candidates
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider transition-colors duration-300">
                            Votes
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider transition-colors duration-300">
                            Dates
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider transition-colors duration-300">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700 transition-colors duration-300">
                    @foreach($elections as $election)
                        @php
                            $displayStatus = $election->getDisplayStatus();
                            $statusClass = match($displayStatus) {
                                'Upcoming' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                'Active' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                default => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'
                            };
                        @endphp
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900 dark:text-gray-100 transition-colors duration-300">
                                            {{ $election->title }}
                                        </div>
                                        <div class="text-xs text-gray-600 dark:text-gray-400 transition-colors duration-300">
                                            {{ Str::limit($election->description, 50) }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }} transition-colors duration-300">
                                    {{ $displayStatus }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300 transition-colors duration-300">
                                <i class="fas fa-users text-purple-600 dark:text-purple-400 mr-1"></i>
                                {{ $election->candidates->count() }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-300 transition-colors duration-300">
                                <i class="fas fa-check-circle text-blue-600 dark:text-blue-400 mr-1"></i>
                                {{ $election->votes_count }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-xs text-gray-600 dark:text-gray-400 transition-colors duration-300">
                                    <div><i class="fas fa-calendar-plus mr-1"></i>{{ $election->start_date->format('M d, Y') }}</div>
                                    <div><i class="fas fa-calendar-times mr-1"></i>{{ $election->end_date->format('M d, Y') }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('elections.show', $election) }}" 
                                       class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 transition-colors duration-200"
                                       title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('elections.edit', $election) }}" 
                                       class="text-purple-600 hover:text-purple-900 dark:text-purple-400 dark:hover:text-purple-300 transition-colors duration-200"
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('elections.destroy', $election) }}" 
                                          method="POST" 
                                          class="inline"
                                          onsubmit="return confirm('Are you sure you want to delete this election?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 transition-colors duration-200"
                                                title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $elections->links() }}
        </div>
    </div>
</div>
```

---

## 🎨 3. Form Input Example (Create/Edit Pages)

```blade
<div class="mb-4">
    <label class="block text-sm font-semibold text-gray-800 dark:text-gray-200 mb-2 transition-colors duration-300">
        Election Title
    </label>
    <input 
        type="text" 
        name="title" 
        required 
        value="{{ $election->title ?? old('title') }}" 
        placeholder="Enter election title"
        class="w-full p-3 border rounded-lg 
               bg-gray-50 dark:bg-gray-900 
               text-gray-900 dark:text-gray-100 
               border-gray-300 dark:border-gray-700 
               focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:focus:ring-indigo-800 
               placeholder-gray-400 dark:placeholder-gray-500
               transition-colors duration-300
               @error('title') border-red-500 dark:border-red-500 @enderror">
    @error('title')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400 transition-colors duration-300">{{ $message }}</p>
    @enderror
</div>
```

---

## 🎯 4. Status Badge Component (Reusable)

```blade
@php
    $statusClasses = [
        'Upcoming' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
        'Active' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
        'Closed' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
    ];
    $statusIcons = [
        'Upcoming' => '⏰',
        'Active' => '🟢',
        'Closed' => '🔴',
    ];
@endphp

<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClasses[$status] ?? '' }} transition-colors duration-300">
    {{ $statusIcons[$status] ?? '' }} {{ $status }}
</span>
```

---

## 💡 Key Features

1. ✅ **Full Dark Mode Support** - All text, backgrounds, and borders adapt
2. ✅ **Smooth Transitions** - `transition-colors duration-300` for theme switching
3. ✅ **Consistent Design** - Same color tokens across all components
4. ✅ **Accessible** - High contrast ratios in both themes
5. ✅ **Interactive** - Hover states and focus rings
6. ✅ **Responsive** - Works on all screen sizes
7. ✅ **Icon Support** - FontAwesome icons with proper colors
8. ✅ **Status Colors** - Semantic colors for Active/Upcoming/Closed states

Apply these patterns across all dashboard pages for consistency!
