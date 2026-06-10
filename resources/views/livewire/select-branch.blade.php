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
        <div class="text-center mb-6">
            <h3 class="text-lg font-semibold text-gray-900">{{ __('app.select_branch') }}</h3>
            <p class="text-sm text-gray-500 mt-1">{{ __('app.logged_in_as') }} {{ auth()->user()->name ?? 'User' }}</p>
        </div>

        <div class="space-y-4">
            @foreach($branches as $branch)
            <button wire:click="setBranch({{ $branch->id }})" 
                    class="w-full text-start p-4 rounded-lg border border-gray-200 hover:border-emerald-500 hover:bg-emerald-50 transition-colors focus:outline-none focus:ring-2 focus:ring-emerald-500 flex justify-between items-center group">
                <div class="flex flex-col">
                    <h4 class="font-bold text-gray-900">{{ app()->getLocale() == 'ar' ? ($branch->name_ar ?? $branch->name) : $branch->name }}</h4>
                    <p class="text-sm text-gray-500 mt-1">{{ $branch->address ?? 'Industrial Area' }}</p>
                </div>
                <div class="text-emerald-500 opacity-0 group-hover:opacity-100 transition-opacity">
                    <svg class="w-6 h-6 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </div>
            </button>
            @endforeach
        </div>
        
        <div class="mt-6 pt-6 border-t border-gray-100 text-center">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm text-red-500 hover:text-red-700 font-medium">
                    {{ __('app.logout') }}
                </button>
            </form>
        </div>
    </div>
</div>
