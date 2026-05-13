<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TalentFlow — Find Your Dream Job Today</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-hero {
            background: linear-gradient(135deg, #f0f4ff 0%, #fafafa 50%, #f0fdf4 100%);
        }
        .gradient-text {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .card-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        }
        .company-logo {
            transition: all 0.2s ease;
            filter: grayscale(100%);
            opacity: 0.5;
        }
        .company-logo:hover {
            filter: grayscale(0%);
            opacity: 1;
        }
    </style>
</head>
<body class="bg-white text-gray-900 antialiased">

    {{-- ============================= --}}
    {{-- NAVBAR --}}
    {{-- ============================= --}}
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            {{-- Logo --}}
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                    <span class="text-white text-sm font-bold">TF</span>
                </div>
                <span class="text-lg font-bold text-gray-900">TalentFlow</span>
            </div>

            {{-- Nav Links --}}
            <div class="hidden md:flex items-center gap-8">
                <a href="#" class="text-sm font-medium text-blue-600 border-b-2 border-blue-600 pb-0.5">Explore</a>
                <a href="#" class="text-sm text-gray-500 hover:text-gray-900 transition-colors">Companies</a>
                <a href="#" class="text-sm text-gray-500 hover:text-gray-900 transition-colors">Salaries</a>
            </div>

            {{-- Auth Buttons --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors px-4 py-2">
                    Log In
                </a>
                <a href="{{ route('register') }}" class="text-sm font-medium bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl transition-colors">
                    Sign Up
                </a>
            </div>
        </div>
    </nav>

    {{-- ============================= --}}
    {{-- HERO SECTION --}}
    {{-- ============================= --}}
    <section class="gradient-hero pt-32 pb-24 px-6 relative overflow-hidden">

        {{-- Blur decorations --}}
        <div class="absolute top-20 right-10 w-96 h-96 bg-blue-200 rounded-full opacity-20 blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-10 left-10 w-80 h-80 bg-purple-200 rounded-full opacity-20 blur-3xl pointer-events-none"></div>
        <div class="absolute top-40 left-1/3 w-64 h-64 bg-green-200 rounded-full opacity-10 blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto text-center relative z-10">

            {{-- Badge --}}
            <div class="inline-flex items-center gap-2 bg-blue-50 border border-blue-100 text-blue-700 text-xs font-semibold px-4 py-1.5 rounded-full mb-6">
                <span class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-pulse"></span>
                Over 142,000 jobs available now
            </div>

            {{-- Headline --}}
            <h1 class="text-5xl md:text-6xl font-black text-gray-900 leading-tight mb-6 max-w-4xl mx-auto">
                Find Your <span class="gradient-text">Dream Job</span> Today
            </h1>

            {{-- Subheadline --}}
            <p class="text-lg text-gray-500 max-w-xl mx-auto mb-10 leading-relaxed">
                Connect with top companies, discover personalized opportunities, and
                take the next big step in your professional journey.
            </p>

            {{-- Search Bar --}}
            <div class="max-w-2xl mx-auto bg-white border border-gray-200 rounded-2xl shadow-lg p-2 flex flex-col md:flex-row gap-2 mb-6">
                <div class="flex items-center gap-2 flex-1 px-3">
                    <i data-lucide="search" class="w-4 h-4 text-gray-400 flex-shrink-0"></i>
                    <input
                        type="text"
                        placeholder="Job title, keywords, or company"
                        class="flex-1 text-sm text-gray-900 outline-none placeholder-gray-400 py-2"
                    >
                </div>
                <div class="hidden md:block w-px bg-gray-200 my-2"></div>
                <div class="flex items-center gap-2 flex-1 px-3">
                    <i data-lucide="map-pin" class="w-4 h-4 text-gray-400 flex-shrink-0"></i>
                    <input
                        type="text"
                        placeholder="City, state, or zip code"
                        class="flex-1 text-sm text-gray-900 outline-none placeholder-gray-400 py-2"
                    >
                </div>
                <a href="{{ route('login') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-6 py-3 rounded-xl transition-colors flex-shrink-0">
                    Search Jobs
                </a>
            </div>

            {{-- Popular Tags --}}
            <div class="flex items-center justify-center gap-2 flex-wrap">
                <span class="text-xs text-gray-400 font-medium">Popular:</span>
                @foreach(['Software Engineer', 'Product Manager', 'Data Scientist', 'UI/UX Designer'] as $tag)
                    <a href="#" class="text-xs text-gray-600 hover:text-blue-600 border border-gray-200 hover:border-blue-200 hover:bg-blue-50 px-3 py-1 rounded-full transition-colors">
                        {{ $tag }}
                    </a>
                @endforeach
            </div>

        </div>
    </section>

    {{-- ============================= --}}
    {{-- TRUSTED COMPANIES --}}
    {{-- ============================= --}}
    <section class="py-16 px-6 border-y border-gray-100">
        <div class="max-w-5xl mx-auto">
            <p class="text-center text-xs font-semibold text-gray-400 tracking-widest uppercase mb-10">
                Trusted by Industry Leaders
            </p>
            <div class="flex items-center justify-center gap-12 flex-wrap">
                @foreach(['TechCorp', 'Innova', 'GlobalNet', 'Nexus', 'Quantum'] as $company)
                    <span class="company-logo text-xl font-bold text-gray-400 cursor-pointer">
                        {{ $company }}
                    </span>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================= --}}
    {{-- STATS SECTION --}}
    {{-- ============================= --}}
    <section class="py-16 px-6 bg-white">
        <div class="max-w-5xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            @foreach([
                ['124K+', 'Active Users'],
                ['8,400+', 'Open Positions'],
                ['2,500+', 'Companies'],
                ['76%', 'Hiring Success Rate'],
            ] as [$number, $label])
                <div>
                    <p class="text-3xl font-black text-gray-900 mb-1">{{ $number }}</p>
                    <p class="text-sm text-gray-500">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ============================= --}}
    {{-- FEATURED JOBS --}}
    {{-- ============================= --}}
    <section class="py-20 px-6 bg-gray-50">
        <div class="max-w-7xl mx-auto">

            <div class="flex items-end justify-between mb-10">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900">Featured Opportunities</h2>
                    <p class="text-gray-500 text-sm mt-1">Hand-picked roles from top companies actively hiring.</p>
                </div>
                <a href="{{ route('login') }}" class="text-sm text-blue-600 font-medium hover:underline flex items-center gap-1">
                    Explore Jobs
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach([
                    ['T', 'bg-blue-100 text-blue-600', 'Senior Frontend Engineer', 'TechCorp Inc.', 'San Francisco, CA', '$140k - $180k', 'Full-time', ['React', 'TypeScript']],
                    ['I', 'bg-purple-100 text-purple-600', 'Product Design Lead', 'Innova Studios', 'Remote', '$130k - $160k', 'Full-time', ['Figma', 'Prototyping']],
                    ['G', 'bg-green-100 text-green-600', 'Data Scientist', 'GlobalNet Systems', 'New York, NY', '$150k - $190k', 'Contract', ['Python', 'ML']],
                ] as [$letter, $color, $title, $company, $location, $salary, $type, $skills])
                    <div class="bg-white border border-gray-200 rounded-2xl p-5 card-hover relative">
                        {{-- Bookmark --}}
                        <button class="absolute top-4 right-4 text-gray-300 hover:text-gray-500 transition-colors">
                            <i data-lucide="bookmark" class="w-4 h-4"></i>
                        </button>

                        {{-- Company Logo --}}
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-xl {{ $color }} flex items-center justify-center font-bold text-sm flex-shrink-0">
                                {{ $letter }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $title }}</p>
                                <p class="text-xs text-gray-500">{{ $company }}</p>
                            </div>
                        </div>

                        {{-- Tags --}}
                        <div class="flex flex-wrap gap-1.5 mb-4">
                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">Remote</span>
                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">{{ $type }}</span>
                            <span class="text-xs bg-green-50 text-green-600 px-2 py-1 rounded-full font-medium">Actively Hiring</span>
                        </div>

                        {{-- Info --}}
                        <div class="flex items-center gap-4 mb-4 text-xs text-gray-500">
                            <span class="flex items-center gap-1">
                                <i data-lucide="map-pin" class="w-3 h-3"></i>
                                {{ $location }}
                            </span>
                            <span class="flex items-center gap-1">
                                <i data-lucide="banknote" class="w-3 h-3"></i>
                                {{ $salary }}
                            </span>
                        </div>

                        {{-- Skill Tags --}}
                        <div class="flex gap-1.5 mb-5">
                            @foreach($skills as $skill)
                                <span class="text-xs bg-blue-50 text-blue-600 px-2 py-1 rounded-full">{{ $skill }}</span>
                            @endforeach
                        </div>

                        {{-- CTA --}}
                        <a href="{{ route('login') }}" class="block text-center text-sm font-medium text-blue-600 hover:text-blue-700 border border-blue-200 hover:bg-blue-50 py-2 rounded-xl transition-colors">
                            View Details
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================= --}}
    {{-- HOW IT WORKS --}}
    {{-- ============================= --}}
    <section class="py-20 px-6 bg-white">
        <div class="max-w-5xl mx-auto text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">How TalentFlow Works</h2>
            <p class="text-gray-500 text-sm mb-14">Three simple steps to your next opportunity.</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                @foreach([
                    ['user-plus', 'bg-blue-50 text-blue-600', '01', 'Create Your Profile', 'Sign up and build your professional profile with your skills, experience, and preferences.'],
                    ['search', 'bg-purple-50 text-purple-600', '02', 'Discover Matches', 'Our smart matching system finds jobs that align with your skills and career goals.'],
                    ['check-circle', 'bg-green-50 text-green-600', '03', 'Get Hired', 'Apply with one click, connect with recruiters, and land your dream role.'],
                ] as [$icon, $color, $step, $title, $desc])
                    <div class="flex flex-col items-center text-center">
                        <div class="w-16 h-16 {{ $color }} rounded-2xl flex items-center justify-center mb-4 relative">
                            <i data-lucide="{{ $icon }}" class="w-7 h-7"></i>
                            <span class="absolute -top-2 -right-2 w-6 h-6 bg-gray-900 text-white text-xs font-bold rounded-full flex items-center justify-center">
                                {{ $step[1] }}
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-gray-900 mb-2">{{ $title }}</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============================= --}}
    {{-- CTA SECTION --}}
    {{-- ============================= --}}
    <section class="py-20 px-6">
        <div class="max-w-4xl mx-auto">
            <div class="rounded-3xl p-12 text-center relative overflow-hidden" style="background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);">
                {{-- Decorations --}}
                <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white opacity-5 rounded-full translate-y-1/2 -translate-x-1/2"></div>

                <div class="relative z-10">
                    <h2 class="text-3xl font-black text-white mb-3">Ready to Find Your Next Role?</h2>
                    <p class="text-blue-100 text-sm mb-8 max-w-md mx-auto">
                        Join thousands of professionals who found their dream jobs through TalentFlow.
                    </p>
                    <div class="flex items-center justify-center gap-3 flex-wrap">
                        <a href="{{ route('register') }}" class="bg-white text-blue-600 hover:bg-blue-50 text-sm font-bold px-8 py-3 rounded-xl transition-colors">
                            Get Started Free
                        </a>
                        <a href="{{ route('login') }}" class="border border-white/30 text-white hover:bg-white/10 text-sm font-medium px-8 py-3 rounded-xl transition-colors">
                            Browse Jobs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================= --}}
    {{-- FOOTER --}}
    {{-- ============================= --}}
    <footer class="border-t border-gray-100 py-10 px-6">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 bg-blue-600 rounded-lg flex items-center justify-center">
                    <span class="text-white text-xs font-bold">TF</span>
                </div>
                <span class="text-sm font-semibold text-gray-700">TalentFlow</span>
            </div>
            <p class="text-xs text-gray-400">© 2024 TalentFlow. All rights reserved.</p>
            <div class="flex items-center gap-6">
                <a href="#" class="text-xs text-gray-400 hover:text-gray-600 transition-colors">Privacy</a>
                <a href="#" class="text-xs text-gray-400 hover:text-gray-600 transition-colors">Terms</a>
                <a href="#" class="text-xs text-gray-400 hover:text-gray-600 transition-colors">Contact</a>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();
    </script>

</body>
</html>