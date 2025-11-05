@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100 placeholder-gray-400 dark:placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500 dark:focus:border-pink-500 dark:focus:ring-pink-500 rounded-lg shadow-sm dark:shadow-lg']) }}>
