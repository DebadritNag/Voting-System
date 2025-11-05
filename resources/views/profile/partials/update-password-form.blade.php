<section>
    <header class="pb-6 border-b border-gray-200 dark:border-slate-700">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-slate-100">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-3 text-base text-gray-600 dark:text-slate-400">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-8 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" :value="__('Current Password')" />
            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-3 block w-full px-4 py-3 text-gray-900 dark:text-slate-100" autocomplete="current-password" placeholder="Enter your current password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" />
            <x-text-input id="update_password_password" name="password" type="password" class="mt-3 block w-full px-4 py-3 text-gray-900 dark:text-slate-100" autocomplete="new-password" placeholder="Enter a new password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-3 block w-full px-4 py-3 text-gray-900 dark:text-slate-100" autocomplete="new-password" placeholder="Confirm your password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4 pt-6">
            <x-primary-button>{{ __('Save Changes') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-sm font-semibold text-green-600 dark:text-green-400 animate-pulse"
                >✓ {{ __('Password updated successfully.') }}</p>
            @endif
        </div>
    </form>
</section>
