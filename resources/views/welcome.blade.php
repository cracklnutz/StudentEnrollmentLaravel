<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>{{ config('app.name', 'Student Enrollment') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-950 via-purple-950 to-indigo-900 text-white antialiased flex flex-col">

    {{-- Top Navigation --}}
    <header class="w-full px-6 py-5 flex items-center justify-between max-w-6xl mx-auto">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-sky-500 flex items-center justify-center shadow-md shadow-sky-500/20">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
            <div>
                <div class="font-bold text-sm tracking-tight leading-none">Student Enrollment</div>
                <div class="text-xs text-indigo-300 mt-0.5">Academic Portal</div>
            </div>
        </div>

        @if (Route::has('login'))
            <nav class="flex items-center gap-2">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-4 py-2 rounded-xl bg-sky-500 hover:bg-sky-400 text-white text-sm font-medium transition shadow-sm">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-indigo-100 hover:text-white hover:bg-white/10 text-sm font-medium transition">
                        Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-sky-500 hover:bg-sky-400 text-white text-sm font-medium transition shadow-sm">
                            Register
                        </a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    {{-- Centered Hero --}}
    <main class="flex-1 flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-lg bg-white/10 backdrop-blur-md border border-white/15 rounded-3xl p-10 shadow-2xl flex flex-col items-center text-center gap-6">

            {{-- Badge --}}
            <div class="w-16 h-16 rounded-2xl bg-sky-500 flex items-center justify-center shadow-lg shadow-sky-500/30">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>

            {{-- Title & Subtitle --}}
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-white">Student Enrollment System</h1>
                <p class="mt-1.5 text-sm text-indigo-300">Academic Portal</p>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-wrap justify-center gap-3 w-full">
                @auth
                    <a href="{{ url('/dashboard') }}" class="flex-1 min-w-32 px-6 py-3 rounded-xl bg-sky-500 hover:bg-sky-400 text-white font-semibold text-sm transition shadow-lg shadow-sky-500/25 text-center">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="flex-1 min-w-32 px-6 py-3 rounded-xl bg-sky-500 hover:bg-sky-400 text-white font-semibold text-sm transition shadow-lg shadow-sky-500/25 text-center">
                        Sign In
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="flex-1 min-w-32 px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-sm transition text-center">
                            Create Account
                        </a>
                    @endif
                @endauth
            </div>

        </div>
    </main>

</body>
</html>
