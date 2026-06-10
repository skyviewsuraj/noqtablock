<?php app()->setLocale(session('locale', 'en')); ?>
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('app.system_name') }}</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Scripts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Tajawal', sans-serif; }
    </style>
    @livewireStyles
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-50 flex flex-col min-h-screen">
    
    <!-- Top Right Corner -->
    <div class="absolute top-4 {{ app()->getLocale() == 'ar' ? 'left-4' : 'right-4' }}">
        <a href="{{ route('lang.switch', app()->getLocale() == 'en' ? 'ar' : 'en') }}" class="inline-flex items-center gap-2 border border-gray-300 rounded-full px-4 py-2 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 shadow-sm transition-colors cursor-pointer">
            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
            {{ app()->getLocale() == 'en' ? 'العربية' : 'English' }}
        </a>
    </div>

    <div class="flex-1 flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        {{ $slot }}
    </div>

    @livewireScripts
</body>
</html>
