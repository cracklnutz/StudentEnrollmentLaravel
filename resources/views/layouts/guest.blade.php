<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

            <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-indigo-950 via-indigo-900 to-violet-900">

            {{-- Brand Logo --}}
            <div class="flex flex-col items-center gap-3 mb-2">
                <a href="/" class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-sky-500 rounded-2xl flex items-center justify-center shadow-lg">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422A12.083 12.083 0 0121 13.5c0 3.866-4.03 7-9 7s-9-3.134-9-7c0-.23.008-.457.024-.68L12 14z"/>
                        </svg>
                    </div>
                    <div class="text-left">
                        <div class="text-lg font-bold text-white leading-tight">Student Enrollment</div>
                        <div class="text-xs text-indigo-300 leading-tight">Academic Portal</div>
                    </div>
                </a>
            </div>

            {{-- Auth Card --}}
            <div class="w-full sm:max-w-md mt-4 px-6 py-7 bg-white rounded-2xl shadow-2xl border border-purple-100/80 overflow-hidden">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
