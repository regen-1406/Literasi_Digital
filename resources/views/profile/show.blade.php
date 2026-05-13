<x-app-layout title="Candidate Profile">

    {{-- Back --}}
    <div class="mb-6">
        <a href="{{ route('applications.index') }}"
           class="flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back to Applications
        </a>
    </div>

    {{-- Hero Banner --}}
    <div class="card p-0 overflow-hidden mb-4">
        <div class="h-32 bg-gradient-to-r from-blue-500 to-blue-700"></div>
        <div class="px-6 pb-6">
            <div class="flex items-end justify-between -mt-10 mb-4">
                <div class="w-20 h-20 bg-white rounded-2xl border-4 border-white shadow-md flex items-center justify-center">
                    <span class="text-blue-600 font-bold text-2xl">
                        {{ strtoupper(substr($candidate->user->name, 0, 2)) }}
                    </span>
                </div>
                <div class="flex items-center gap-2 mt-12">
                    <button class="btn-ghost flex items-center gap-2 text-sm">
                        <i data-lucide="upload" class="w-4 h-4"></i>
                        Upload CV
                    </button>
                    <button class="btn-primary flex items-center gap-2 text-sm">
                        <i data-lucide="pencil" class="w-4 h-4"></i>
                        Edit Profile
                    </button>
                </div>
            </div>
            <h1 class="text-xl font-bold text-gray-900">{{ $candidate->user->name }}</h1>
            <p class="text-gray-500 text-sm mt-0.5">{{ $candidate->headline }}</p>
            <div class="flex items-center gap-4 mt-2">
                @if($candidate->location)
                <span class="flex items-center gap-1 text-xs text-gray-400">
                    <i data-lucide="map-pin" class="w-3 h-3"></i>
                    {{ $candidate->location }}
                </span>
                @endif
                @if($candidate->availability === 'open')
                <span class="flex items-center gap-1 text-xs text-green-500 font-medium">
                    <i data-lucide="briefcase" class="w-3 h-3"></i>
                    Open to Work
                </span>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        {{-- Left --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- About --}}
            @if($candidate->bio)
            <div class="card">
                <h2 class="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
                    <i data-lucide="user" class="w-4 h-4 text-blue-500"></i>
                    About
                </h2>
                <p class="text-sm text-gray-600 leading-relaxed">{{ $candidate->bio }}</p>
            </div>
            @endif

            {{-- Experience --}}
            <div class="card">
                <h2 class="text-sm font-semibold text-gray-900 mb-5 flex items-center gap-2">
                    <i data-lucide="briefcase" class="w-4 h-4 text-blue-500"></i>
                    Experience
                </h2>
                <div class="relative">
                    <div class="absolute left-3 top-0 bottom-0 w-px bg-gray-100"></div>
                    <div class="space-y-6">

                        <div class="relative flex gap-4">
                            <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0 z-10">
                                <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                            </div>
                            <div class="flex-1 pb-2">
                                <p class="text-sm font-semibold text-gray-900">{{ $candidate->headline }}</p>
                                <p class="text-xs text-blue-600 font-medium mt-0.5">TechNova Solutions</p>
                                <p class="text-xs text-gray-400 mt-0.5">Jan 2021 – Present · 3 yrs 9 mos</p>
                                <ul class="mt-3 space-y-1.5">
                                    <li class="text-xs text-gray-600 flex items-start gap-2">
                                        <span class="text-gray-400 mt-0.5">—</span>
                                        Spearheaded the migration of a legacy frontend to a micro-frontend architecture.
                                    </li>
                                    <li class="text-xs text-gray-600 flex items-start gap-2">
                                        <span class="text-gray-400 mt-0.5">—</span>
                                        Improved core web vitals by 40% through code splitting.
                                    </li>
                                    <li class="text-xs text-gray-600 flex items-start gap-2">
                                        <span class="text-gray-400 mt-0.5">—</span>
                                        Mentored a team of 4 mid-level developers.
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="relative flex gap-4">
                            <div class="w-6 h-6 bg-gray-100 rounded-full flex items-center justify-center flex-shrink-0 z-10">
                                <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-900">Frontend Developer</p>
                                <p class="text-xs text-blue-600 font-medium mt-0.5">Starlight Media</p>
                                <p class="text-xs text-gray-400 mt-0.5">Mar 2018 – Dec 2020 · 2 yrs 10 mos</p>
                                <ul class="mt-3 space-y-1.5">
                                    <li class="text-xs text-gray-600 flex items-start gap-2">
                                        <span class="text-gray-400 mt-0.5">—</span>
                                        Developed responsive UIs for high-traffic media publishing platforms.
                                    </li>
                                    <li class="text-xs text-gray-600 flex items-start gap-2">
                                        <span class="text-gray-400 mt-0.5">—</span>
                                        Collaborated with UX designers to implement accessible components.
                                    </li>
                                </ul>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        {{-- Right --}}
        <div class="space-y-4">

            {{-- Skills --}}
            <div class="card">
                <h2 class="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
                    <i data-lucide="code-2" class="w-4 h-4 text-blue-500"></i>
                    Skills & Expertise
                </h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($candidate->skills as $skill)
                    <span class="bg-gray-100 text-gray-700 text-xs font-medium px-3 py-1.5 rounded-lg">
                        {{ $skill->name }}
                    </span>
                    @endforeach
                </div>
            </div>

            {{-- Education --}}
            <div class="card">
                <h2 class="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
                    <i data-lucide="graduation-cap" class="w-4 h-4 text-blue-500"></i>
                    Education
                </h2>
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 bg-blue-50 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i data-lucide="building-2" class="w-4 h-4 text-blue-500"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">University of California, Berkeley</p>
                        <p class="text-xs text-gray-500 mt-0.5">B.S. Computer Science</p>
                        <p class="text-xs text-gray-400 mt-0.5">2014 – 2018</p>
                    </div>
                </div>
            </div>

            {{-- Quick Contact --}}
            <div class="card">
                <h2 class="text-sm font-semibold text-gray-900 mb-3">Quick Contact</h2>
                <div class="space-y-2">
                    <div class="flex items-center gap-2 text-sm text-gray-600">
                        <i data-lucide="mail" class="w-4 h-4 text-gray-400"></i>
                        {{ $candidate->user->email }}
                    </div>
                    @if($candidate->github)
                    <div class="flex items-center gap-2 text-sm text-blue-600">
                        <i data-lucide="github" class="w-4 h-4 text-gray-400"></i>
                        {{ $candidate->github }}
                    </div>
                    @endif
                </div>
            </div>

        </div>

    </div>

</x-app-layout>