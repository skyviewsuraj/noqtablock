<div class="w-full max-w-md mx-auto">
    <div class="text-center mb-8">
        <div class="mx-auto h-14 w-14 bg-emerald-600 rounded-full flex items-center justify-center mb-4">
            <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
        </div>
        <h2 class="text-3xl font-bold text-gray-900">
            {{ __('app.system_name') }}
        </h2>
    </div>

    <div class="bg-white py-8 px-6 shadow-sm rounded-xl border border-gray-100">
        <form wire:submit.prevent="authenticate" class="space-y-6">
            
            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.email_address') }}</label>
                <input wire:model="email" id="email" type="email" required autofocus placeholder="admin@blockfactory.com"
                    class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                @error('email') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Demo Hint -->
            {{-- <div class="text-xs text-gray-500 bg-gray-50 p-3 rounded-lg border border-gray-100">
                {{ __('app.demo_logins') }}: <strong>admin@blockfactory.com</strong> <br>
                or <strong>sales@blockfactory.com</strong>
            </div> --}}

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">{{ __('app.password') }}</label>
                <input wire:model="password" id="password" type="password" required
                    class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm">
                @error('password') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input wire:model="remember" id="remember_me" type="checkbox"
                        class="h-4 w-4 text-emerald-600 focus:ring-emerald-500 border-gray-300 rounded">
                    <label for="remember_me" class="{{ app()->getLocale() == 'ar' ? 'mr-2' : 'ml-2' }} block text-sm text-gray-900">
                        {{ __('app.remember_me') }}
                    </label>
                </div>
            </div>

            <div>
                <button type="submit" wire:loading.attr="disabled"
                    class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition-colors">
                    <span wire:loading.remove wire:target="authenticate">{{ __('app.login') }}</span>
                    <span wire:loading wire:target="authenticate">...</span>
                </button>
            </div>
        </form>
    </div>
</div>
