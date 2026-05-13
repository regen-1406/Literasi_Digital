@props(['title' => 'Dashboard'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TalentFlow — {{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-gray-50">

<div class="flex h-screen overflow-hidden">

    {{-- SIDEBAR --}}
    <aside class="w-64 min-w-64 bg-white border-r border-gray-100 flex flex-col fixed h-full z-30">

        {{-- Logo --}}
        <div class="px-5 py-5 border-b border-gray-100">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                    <span class="text-white font-bold text-sm">TF</span>
                </div>
                <div>
                    <p class="font-bold text-blue-600 text-sm leading-none">TalentFlow</p>
                    <p class="text-gray-400 text-xs mt-0.5">
                        {{ auth()->user()->role === 'recruiter' ? 'Recruiter Pro' : 'Job Seeker' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Tombol Utama --}}
        <div class="px-4 pt-4">
            @if(auth()->user()->role === 'recruiter')
                <a href="{{ route('jobs.create') }}"
                   class="flex items-center justify-center gap-2 w-full bg-blue-600 text-white text-sm font-medium py-2.5 rounded-xl hover:bg-blue-700 transition-colors">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Post a New Job
                </a>
            @else
                <a href="{{ route('jobs.index') }}"
                   class="flex items-center justify-center gap-2 w-full bg-blue-600 text-white text-sm font-medium py-2.5 rounded-xl hover:bg-blue-700 transition-colors">
                    <i data-lucide="search" class="w-4 h-4"></i>
                    Find Jobs
                </a>
            @endif
        </div>

        {{-- Nav Links --}}
        <nav class="flex-1 px-4 space-y-1 mt-4">

            @if(auth()->user()->role === 'recruiter')
                {{-- MENU RECRUITER --}}
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors
                       {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                    Dashboard
                </a>
                <a href="{{ route('jobs.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors
                       {{ request()->routeIs('jobs.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="briefcase" class="w-4 h-4"></i>
                    Browse Jobs
                </a>
                <a href="{{ route('applications.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors
                       {{ request()->routeIs('applications.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="users" class="w-4 h-4"></i>
                    Applications
                </a>
                <a href="{{ route('messages.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors
                       {{ request()->routeIs('messages.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                    Messages
                </a>
                <a href="{{ route('analytics.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors
                       {{ request()->routeIs('analytics.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                    Analytics
                </a>

            @else
                {{-- MENU CANDIDATE --}}
                <a href="{{ route('candidate.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors
                       {{ request()->routeIs('candidate.dashboard') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                    Dashboard
                </a>
                <a href="{{ route('jobs.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors
                       {{ request()->routeIs('jobs.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="briefcase" class="w-4 h-4"></i>
                    Browse Jobs
                </a>
                    <a href="{{ route('my-applications.index') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors
                        {{ request()->is('my-applications*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i data-lucide="file-text" class="w-4 h-4"></i>
                        My Applications
                    </a>
                    <a href="{{ route('candidate.skills.index') }}"
                    class="sidebar-link {{ request()->routeIs('candidate.skills.*') ? 'active' : '' }}">
                        <i data-lucide="code-2" class="w-4 h-4"></i>
                        My Skills
                    </a>

                <a href="{{ route('messages.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors
                       {{ request()->routeIs('messages.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                    Messages
                </a>
            @endif

        </nav>

        {{-- Bottom Nav --}}
        <div class="p-4 border-t border-gray-100 space-y-1">
            <a href="{{ route('settings.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors
                   {{ request()->routeIs('settings.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                <i data-lucide="settings" class="w-4 h-4"></i>
                Settings
            </a>
            <a href="#"
               class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-gray-500 hover:bg-gray-50 hover:text-gray-900 transition-colors">
                <i data-lucide="help-circle" class="w-4 h-4"></i>
                Help Center
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-red-500 hover:bg-red-50 transition-colors">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    Logout
                </button>
            </form>
        </div>

    </aside>

    {{-- MAIN CONTENT --}}
    <main class="flex-1 ml-64 overflow-y-auto">

        {{-- HEADER --}}
        <header class="bg-white border-b border-gray-100 sticky top-0 z-20">
            <div class="h-16 px-8 flex items-center">
                <div class="relative w-96">
                    <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text"
                           placeholder="{{ auth()->user()->role === 'recruiter' ? 'Search candidates, jobs...' : 'Search jobs, companies...' }}"
                           class="w-full pl-10 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-300">
                </div>
                <div class="flex items-center gap-5 ml-4">
                    <span class="text-sm text-gray-500 font-medium cursor-pointer hover:text-gray-700">Network</span>
                    <span class="text-sm text-blue-600 font-medium cursor-pointer border-b-2 border-blue-600 pb-0.5">Insights</span>
                </div>
                <div class="ml-auto flex items-center gap-3">
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 text-gray-500">
                        <i data-lucide="bell" class="w-4 h-4"></i>
                    </button>
                    <button class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 text-gray-500">
                        <i data-lucide="moon" class="w-4 h-4"></i>
                    </button>
                    <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center cursor-pointer">
                        <span class="text-white text-xs font-semibold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                    </div>
                </div>
            </div>
        </header>

        {{-- PAGE CONTENT --}}
        <div class="p-8">
            {{ $slot }}
        </div>

    </main>
</div>

<script>
    lucide.createIcons();
</script>
</body>
</html>