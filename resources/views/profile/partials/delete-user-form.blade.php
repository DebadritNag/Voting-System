<section class="space-y-6">
    <header class="pb-6 border-b border-gray-200 dark:border-slate-700">
        <h2 class="text-2xl font-bold text-red-600 dark:text-red-400">
            {{ __('Delete Account') }}
        </h2>

        <p class="mt-3 text-base text-gray-600 dark:text-slate-400">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </p>
    </header>

    <button 
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        type="button"
        class="inline-flex items-center px-6 py-3 bg-red-600 dark:bg-red-700 border border-transparent rounded-lg font-semibold text-sm text-white uppercase tracking-widest hover:bg-red-700 dark:hover:bg-red-600 active:bg-red-800 dark:active:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-slate-800 transition ease-in-out duration-150 shadow-lg hover:shadow-xl hover:scale-105 transform"
    >
        {{ __('Delete Account') }}
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-8">
            @csrf
            @method('delete')

            <h2 class="text-2xl font-bold text-red-600 dark:text-red-400">
                {{ __('Are you sure you want to delete your account?') }}
            </h2>

            <p class="mt-3 text-base text-gray-600 dark:text-slate-400">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>

            <div class="mt-6">
                <label for="password" class="block font-semibold text-sm text-gray-700 dark:text-slate-200 mb-2">{{ __('Password') }}</label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    class="block w-full px-4 py-3 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-slate-100 text-gray-900 placeholder-gray-400 dark:placeholder-slate-400 rounded-lg focus:border-red-500 focus:ring-red-500 dark:focus:border-red-400 dark:focus:ring-red-400 transition-colors"
                    placeholder="{{ __('Confirm your password') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-8 flex justify-end gap-3">
                <button 
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="inline-flex items-center px-6 py-2.5 bg-gray-300 dark:bg-slate-700 border border-transparent rounded-lg font-semibold text-sm text-gray-900 dark:text-white uppercase tracking-widest hover:bg-gray-400 dark:hover:bg-slate-600 transition ease-in-out duration-150"
                >
                    {{ __('Cancel') }}
                </button>

                <button
                    type="submit"
                    class="inline-flex items-center px-6 py-2.5 bg-red-600 dark:bg-red-700 border border-transparent rounded-lg font-semibold text-sm text-white uppercase tracking-widest hover:bg-red-700 dark:hover:bg-red-600 active:bg-red-800 dark:active:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-slate-800 transition ease-in-out duration-150 shadow-lg hover:shadow-xl hover:scale-105 transform"
                >
                    {{ __('Delete Account') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
