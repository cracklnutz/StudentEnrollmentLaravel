<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>{{ config('app.name', 'Student Enrollment') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-950 via-purple-950 to-indigo-900 text-white antialiased flex flex-col justify-between">
    <!-- Top Bar -->
    <header class="max-w-6xl w-full mx-auto px-6 py-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-sky-500 flex items-center justify-center shadow-md shadow-sky-500/20">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
            <div>
                <div class="font-bold text-lg tracking-tight leading-none">Student Enrollment</div>
                <div class="text-xs text-indigo-300 mt-0.5">Academic Portal</div>
            </div>
        </div>

        @if (Route::has('login'))
            <nav class="flex items-center gap-3">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-4 py-2 rounded-xl bg-sky-500 hover:bg-sky-400 text-white text-sm font-medium transition shadow-sm">
                        Go to Dashboard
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

    <!-- Center Hero Card -->
    <main class="max-w-5xl w-full mx-auto px-6 py-10">
        <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-3xl p-8 md:p-12 shadow-2xl grid md:grid-cols-12 gap-8 items-center">
            <div class="md:col-span-7 space-y-5">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-500/20 border border-sky-400/30 text-sky-200 text-xs font-semibold uppercase tracking-wider">
                    Automated Prerequisite & Slot Validation
                </span>
                <h1 class="text-3xl md:text-4xl font-bold tracking-tight text-white leading-tight">
                    Web-Based Student Enrollment Management System
                </h1>
                <p class="text-indigo-200 text-base leading-relaxed">
                    Browse degree programs, verify admission requirements, submit enrollments with real-time slot validation, and download official Certificates of Registration.
                </p>
                <div class="pt-2 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-6 py-3 rounded-xl bg-sky-500 hover:bg-sky-400 text-white font-semibold text-sm transition shadow-lg shadow-sky-500/25">
                            Open Portal Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-6 py-3 rounded-xl bg-sky-500 hover:bg-sky-400 text-white font-semibold text-sm transition shadow-lg shadow-sky-500/25">
                            Sign In to Portal
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-sm transition">
                                Create Student Account
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="md:col-span-5 grid grid-cols-1 gap-3.5">
                <div class="bg-white/10 border border-white/15 rounded-2xl p-4 flex items-start gap-3.5">
                    <div class="w-9 h-9 rounded-xl bg-sky-500/25 text-sky-300 flex items-center justify-center shrink-0 font-bold text-sm">01</div>
                    <div>
                        <h2 class="font-semibold text-sm text-white">Prerequisite & Transferee Rules</h2>
                        <p class="text-xs text-indigo-200 mt-1">Automatically validates required admission documents and transferee records before enlistment.</p>
                    </div>
                </div>
                <div class="bg-white/10 border border-white/15 rounded-2xl p-4 flex items-start gap-3.5">
                    <div class="w-9 h-9 rounded-xl bg-purple-400/25 text-purple-200 flex items-center justify-center shrink-0 font-bold text-sm">02</div>
                    <div>
                        <h2 class="font-semibold text-sm text-white">Atomic Slot Allocation</h2>
                        <p class="text-xs text-indigo-200 mt-1">Prevents overbooking and generates sequential student numbers upon Registrar approval.</p>
                    </div>
                </div>
                <div class="bg-white/10 border border-white/15 rounded-2xl p-4 flex items-start gap-3.5">
                    <div class="w-9 h-9 rounded-xl bg-emerald-400/25 text-emerald-200 flex items-center justify-center shrink-0 font-bold text-sm">03</div>
                    <div>
                        <h2 class="font-semibold text-sm text-white">Instant COR & Audit Trail</h2>
                        <p class="text-xs text-indigo-200 mt-1">Provides printable Certificates of Registration and complete administrative audit logs.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="max-w-6xl w-full mx-auto px-6 py-5 text-center text-xs text-indigo-300/80">
        Student Enrollment Management System &bull; Laravel {{ Illuminate\Foundation\Application::VERSION }}
    </footer>
</body>
</html>
