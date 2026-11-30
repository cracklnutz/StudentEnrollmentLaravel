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
    <body class="font-sans antialiased bg-violet-50/40">

        <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">

            {{-- ===== FIXED LEFT SIDEBAR ===== --}}
            {{-- Mobile overlay --}}
            <div
                x-show="sidebarOpen"
                x-transition:enter="transition-opacity ease-linear duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-linear duration-300"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="sidebarOpen = false"
                class="fixed inset-0 z-20 bg-black/50 lg:hidden"
                style="display:none;"
            ></div>

            {{-- Sidebar panel --}}
            <aside
                :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
                class="fixed inset-y-0 left-0 z-30 w-64 bg-indigo-950 text-white flex flex-col transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0"
            >
                {{-- Logo / Brand --}}
                <div class="flex items-center gap-3 px-5 py-5 border-b border-indigo-900">
                    <div class="flex-shrink-0 w-9 h-9 bg-sky-500 rounded-xl flex items-center justify-center shadow">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422A12.083 12.083 0 0121 13.5c0 3.866-4.03 7-9 7s-9-3.134-9-7c0-.23.008-.457.024-.68L12 14z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-white leading-tight">Student Enrollment</div>
                        <div class="text-xs text-indigo-400 leading-tight">Academic Portal</div>
                    </div>
                </div>

                {{-- Navigation --}}
                <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                    @auth
                        {{-- Dashboard --}}
                        <a href="{{ route('dashboard') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150
                                  {{ request()->routeIs('dashboard') ? 'bg-sky-500 text-white shadow-sm' : 'text-indigo-200 hover:bg-indigo-900/60 hover:text-white' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    @endauth

                    {{-- Courses / Program Catalog (all roles) --}}
                    <a href="{{ route('courses.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150
                              {{ request()->routeIs('courses.*') ? 'bg-sky-500 text-white shadow-sm' : 'text-indigo-200 hover:bg-indigo-900/60 hover:text-white' }}">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span>Program Catalog</span>
                    </a>

                    {{-- Student-only links --}}
                    @if (Auth::user()?->role === 'student')
                        <a href="{{ route('enrollments.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150
                                  {{ request()->routeIs('enrollments.*') ? 'bg-sky-500 text-white shadow-sm' : 'text-indigo-200 hover:bg-indigo-900/60 hover:text-white' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                            <span>My Enrollments</span>
                        </a>
                    @endif

                    {{-- Admin-only links --}}
                    @if (Auth::user()?->role === 'admin')
                        <div class="pt-2 pb-1">
                            <span class="px-3 text-xs font-semibold text-indigo-500 uppercase tracking-widest">Administration</span>
                        </div>

                        <a href="{{ route('admin.enrollments.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150
                                  {{ request()->routeIs('admin.enrollments.*') ? 'bg-sky-500 text-white shadow-sm' : 'text-indigo-200 hover:bg-indigo-900/60 hover:text-white' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Approvals</span>
                        </a>

                        <a href="{{ route('admin.users.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150
                                  {{ request()->routeIs('admin.users.*') ? 'bg-sky-500 text-white shadow-sm' : 'text-indigo-200 hover:bg-indigo-900/60 hover:text-white' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>User Management</span>
                        </a>

                        <a href="{{ route('admin.audit-logs.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150
                                  {{ request()->routeIs('admin.audit-logs.*') ? 'bg-sky-500 text-white shadow-sm' : 'text-indigo-200 hover:bg-indigo-900/60 hover:text-white' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                            </svg>
                            <span>Audit Logs</span>
                        </a>

                        <a href="{{ route('admin.reports.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150
                                  {{ request()->routeIs('admin.reports.*') ? 'bg-sky-500 text-white shadow-sm' : 'text-indigo-200 hover:bg-indigo-900/60 hover:text-white' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Reports</span>
                        </a>
                    @endif
                </nav>

                {{-- Sidebar footer: profile link --}}
                @auth
                    <div class="border-t border-indigo-900 p-3">
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-indigo-200 hover:bg-indigo-900/60 hover:text-white transition-colors duration-150">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span>Profile</span>
                        </a>
                    </div>
                @endauth
            </aside>

            {{-- ===== MAIN CONTENT AREA ===== --}}
            <div class="flex-1 flex flex-col min-w-0 lg:ml-0">

                {{-- Top Header Bar --}}
                <header class="sticky top-0 z-10 bg-white border-b border-purple-100 shadow-sm">
                    <div class="flex items-center justify-between h-16 px-4 sm:px-6">
                        {{-- Mobile hamburger --}}
                        <button
                            @click="sidebarOpen = !sidebarOpen"
                            class="lg:hidden p-2 rounded-lg text-gray-500 hover:bg-purple-50 hover:text-indigo-700 transition-colors"
                        >
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>

                        {{-- Page title / header slot --}}
                        <div class="flex-1 min-w-0 ml-4 lg:ml-0">
                            @isset($header)
                                {{ $header }}
                            @endisset
                        </div>

                        {{-- Right side: role badge + user dropdown --}}
                        @auth
                            <div class="flex items-center gap-3 ml-4">
                                {{-- Role badge --}}
                                @if(Auth::user()->role === 'admin')
                                    <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-purple-100 text-purple-800">
                                        Administrator
                                    </span>
                                @else
                                    <span class="hidden sm:inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-sky-100 text-sky-800">
                                        Student
                                    </span>
                                @endif

                                {{-- User dropdown --}}
                                <x-dropdown align="right" width="48">
                                    <x-slot name="trigger">
                                        <button class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-purple-200 text-sm font-medium text-gray-700 bg-white hover:bg-purple-50 focus:outline-none transition-colors duration-150">
                                            <span class="hidden sm:block max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </button>
                                    </x-slot>

                                    <x-slot name="content">
                                        <x-dropdown-link :href="route('profile.edit')">
                                            {{ __('Profile') }}
                                        </x-dropdown-link>

                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <x-dropdown-link :href="route('logout')"
                                                    onclick="event.preventDefault();
                                                                this.closest('form').submit();">
                                                {{ __('Log Out') }}
                                            </x-dropdown-link>
                                        </form>
                                    </x-slot>
                                </x-dropdown>
                            </div>
                        @else
                            <div class="flex items-center gap-3 ml-4">
                                <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-indigo-700">Log in</a>
                                <a href="{{ route('register') }}" class="text-sm text-gray-600 hover:text-indigo-700">Register</a>
                            </div>
                        @endauth
                    </div>
                </header>

                {{-- Page Content --}}
                <main class="flex-1 overflow-auto">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
