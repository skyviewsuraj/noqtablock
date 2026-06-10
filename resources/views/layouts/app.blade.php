<?php app()->setLocale(session('locale', 'en')); ?>
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('app.system_name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Tajawal', sans-serif; }
    </style>
    @livewireStyles
</head>
<body class="bg-gray-50 flex min-h-screen">
    @if(auth()->check() && !request()->routeIs('branch.select'))
    <aside class="w-64 bg-gray-900 text-white flex flex-col">
        <div class="p-4 bg-gray-800 text-xl font-bold">{{ __('app.system_name') }}</div>
        
        @if(session('active_branch_id'))
            @php $activeBranch = \App\Models\Branch::find(session('active_branch_id')); @endphp
            @if($activeBranch)
            <div class="px-4 py-2 bg-gray-800/50 border-b border-gray-700">
                <span class="text-xs text-gray-400 block">{{ __('app.branch') }}</span>
                <span class="text-sm font-semibold text-emerald-400">{{ app()->getLocale() == 'ar' ? $activeBranch->name_ar : $activeBranch->name }}</span>
            </div>
            @endif
        @endif

        <nav class="flex-1 py-4 space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('dashboard') ? 'bg-emerald-600 text-white' : 'text-gray-300' }}">
                <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                {{ __('app.dashboard') }}
            </a>
            <a href="{{ route('loading-orders.create') }}" class="flex items-center px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('loading-orders.create') ? 'bg-emerald-600 text-white' : 'text-gray-300' }}">
                <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                {{ __('app.new_order') }}
            </a>
            <a href="{{ route('customers.index') }}" class="flex items-center px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('customers.*') ? 'bg-emerald-600 text-white' : 'text-gray-300' }}">
                <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                {{ __('app.customers') }}
            </a>
            <a href="{{ route('products.index') }}" class="flex items-center px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('products.*') ? 'bg-emerald-600 text-white' : 'text-gray-300' }}">
                <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                {{ __('app.products') }}
            </a>
            <a href="{{ route('drivers.index') }}" class="flex items-center px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('drivers.*') ? 'bg-emerald-600 text-white' : 'text-gray-300' }}">
                <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                {{ __('app.drivers') }}
            </a>
            <a href="{{ route('reports.index') }}" class="flex items-center px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('reports.*') ? 'bg-emerald-600 text-white' : 'text-gray-300' }}">
                <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                {{ __('app.reports') }}
            </a>
            <a href="{{ route('branches.index') }}" class="flex items-center px-6 py-3 hover:bg-gray-800 {{ request()->routeIs('branches.*') ? 'bg-emerald-600 text-white' : 'text-gray-300' }}">
                <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                {{ __('app.branches') ?? 'Branches' }}
            </a>
        </nav>
        <div class="p-4 border-t border-gray-800 space-y-2">
            <a href="{{ route('lang.switch', app()->getLocale() == 'en' ? 'ar' : 'en') }}" class="flex items-center w-full px-4 py-2 text-sm text-gray-300 hover:bg-gray-800 rounded-md transition-colors">
                <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                {{ app()->getLocale() == 'en' ? 'العربية' : 'English' }}
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-red-400 hover:bg-gray-800 rounded-md transition-colors">
                    <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-3' : 'mr-3' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    {{ __('app.logout') }}
                </button>
            </form>
        </div>
    </aside>
    @endif

    <main class="flex-1 p-4 md:p-8 h-screen overflow-y-auto">
        {{ $slot }}
    </main>

    @livewireScripts
</body>
</html>
