<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TalentFlow — {{ $title ?? 'Dashboard' }}</title>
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
                    <p class="text-gray-400 text-xs mt-0.5">Recruiter Pro</p>
                </div>
            </div>
        </div>

        {{-- Nav Links --}}
        <nav class="flex-1 px-4 space-y-1 mt-4">

            {{-- Semua role --}}
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                <i data-lucide="layout-grid" class="w-4 h-4"></i>
                <span class="text-sm">Dashboard</span>
            </a>

            <a href="{{ route('jobs.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('jobs.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                <i data-lucide="briefcase" class="w-4 h-4"></i>
                <span class="text-sm">Browse Jobs</span>
            </a>

            {{-- Khusus Recruiter --}}
            @if(auth()->user()->role === 'recruiter')
                <a href="{{ route('applications.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('applications.index') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                    <span class="text-sm">Applications</span>
                </a>

                <a href="{{ route('analytics.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('analytics.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="bar-chart-2" class="w-4 h-4"></i>
                    <span class="text-sm">Analytics</span>
                </a>
            @endif

            {{-- Khusus Candidate --}}
            @if(auth()->user()->role === 'candidate')
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('candidate.dashboard') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                    <span class="text-sm">My Applications</span>
                </a>
            @endif

            {{-- Semua role --}}
            <a href="{{ route('messages.index') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('messages.*') ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                <i data-lucide="message-square" class="w-4 h-4"></i>
                <span class="text-sm">Messages</span>
            </a>

        </nav>

        {{-- Bottom --}}
        <div class="p-4 border-t border-gray-100 space-y-1">
            <a href="{{ route('settings.index') }}" class="flex items-center gap-3 px-3 py-2 text-gray-500 rounded-lg hover:bg-gray-50 hover:text-gray-900">
                <i data-lucide="settings" class="w-4 h-4"></i>
                <span class="text-sm">Settings</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2 text-gray-500 rounded-lg hover:bg-gray-50 hover:text-gray-900">
                <i data-lucide="help-circle" class="w-4 h-4"></i>
                <span class="text-sm">Help Center</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3 py-2 text-red-500 rounded-lg hover:bg-red-50">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    <span class="text-sm">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- CONTENT AREA --}}
    <div class="flex-1 ml-64 flex flex-col overflow-hidden">
        {{-- Top Header --}}
        <header class="bg-white border-b border-gray-100 h-16 flex-shrink-0">
            <div class="h-full px-8 flex items-center">
                <div class="relative w-96">
                    <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Search platform..."
                           class="w-full pl-10 pr-4 py-2 bg-gray-50 border-none rounded-xl text-sm focus:ring-2 focus:ring-blue-100 focus:border-blue-300">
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
        <main class="flex-1 p-6 overflow-y-auto">
            {{ $slot }}
        </main>
    </div>
</div>

<script>
    lucide.createIcons();
</script>
</body>
</html>