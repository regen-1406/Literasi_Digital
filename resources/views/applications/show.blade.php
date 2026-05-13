<x-app-layout title="Application Detail">

    {{-- Back --}}
    <div class="mb-6">
        <a href="{{ route('applications.index') }}"
           class="flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back to Applications
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left: Candidate Info --}}
        <div class="lg:col-span-2 space-y-4">

            {{-- Profile Card --}}
            <div class="card">
                <div class="flex items-start gap-4">
                    <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <span class="text-blue-600 font-bold text-xl">
                            {{ strtoupper(substr($application->candidate->user->name, 0, 2)) }}
                        </span>
                    </div>
                    <div class="flex-1">
                        <h1 class="text-xl font-bold text-gray-900">
                            {{ $application->candidate->user->name }}
                        </h1>
                        <p class="text-gray-500 text-sm mt-0.5">
                            {{ $application->candidate->headline }}
                        </p>
                        <div class="flex items-center gap-4 mt-2">
                            @if($application->candidate->location)
                            <span class="flex items-center gap-1 text-xs text-gray-400">
                                <i data-lucide="map-pin" class="w-3 h-3"></i>
                                {{ $application->candidate->location }}
                            </span>
                            @endif
                            <span class="flex items-center gap-1 text-xs text-gray-400">
                                <i data-lucide="mail" class="w-3 h-3"></i>
                                {{ $application->candidate->user->email }}
                            </span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        @if($application->status !== 'closed' && $application->status !== 'rejected')
                        <form method="POST" action="{{ route('applications.status', $application) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" class="btn-ghost text-sm">Reject</button>
                        </form>
                        <form method="POST" action="{{ route('applications.status', $application) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="accepted">
                            <button type="submit" class="btn-primary text-sm">Accept</button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Bio --}}
            @if($application->candidate->bio)
            <div class="card">
                <h2 class="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
                    <i data-lucide="user" class="w-4 h-4 text-blue-500"></i>
                    About
                </h2>
                <p class="text-sm text-gray-600 leading-relaxed">
                    {{ $application->candidate->bio }}
                </p>
            </div>
            @endif

            {{-- Skills --}}
            <div class="card">
                <h2 class="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
                    <i data-lucide="code-2" class="w-4 h-4 text-blue-500"></i>
                    Skills & Expertise
                </h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($application->candidate->skills as $skill)
                    <span class="bg-gray-100 text-gray-700 text-sm font-medium px-3 py-1.5 rounded-lg">
                        {{ $skill->name }}
                    </span>
                    @endforeach
                </div>
            </div>

        </div>

        {{-- Right: Application Info --}}
        <div class="space-y-4">

            {{-- Match Score --}}
            <div class="card">
                <h2 class="text-sm font-semibold text-gray-900 mb-4">Match Score</h2>
                <div class="flex items-center justify-center mb-4">
                    <div class="relative w-28 h-28">
                        <svg viewBox="0 0 100 100" class="w-full h-full -rotate-90">
                            <circle cx="50" cy="50" r="40" fill="none" stroke="#f3f4f6" stroke-width="8"/>
                            <circle cx="50" cy="50" r="40" fill="none"
                                stroke="{{ $application->match_score >= 80 ? '#22c55e' : ($application->match_score >= 50 ? '#f59e0b' : '#ef4444') }}"
                                stroke-width="8"
                                stroke-linecap="round"
                                stroke-dasharray="{{ $application->match_score * 2.51 }} 251"
                            />
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-2xl font-bold text-gray-900">{{ $application->match_score }}%</span>
                            <span class="text-xs font-medium
                                {{ $application->match_score >= 80 ? 'text-green-500' : ($application->match_score >= 50 ? 'text-yellow-500' : 'text-red-500') }}">
                                {{ $application->match_score >= 80 ? 'High Match' : ($application->match_score >= 50 ? 'Medium' : 'Low Match') }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="space-y-2">
                    @foreach($application->jobListing->skills as $skill)
                    <div class="flex items-center gap-2 text-sm">
                        @if($application->candidate->skills->contains('id', $skill->id))
                        <i data-lucide="check-circle" class="w-4 h-4 text-green-500 flex-shrink-0"></i>
                        <span class="text-gray-700">{{ $skill->name }}</span>
                        @else
                        <i data-lucide="x-circle" class="w-4 h-4 text-red-400 flex-shrink-0"></i>
                        <span class="text-gray-400">{{ $skill->name }}</span>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Application Info --}}
            <div class="card">
                <h2 class="text-sm font-semibold text-gray-900 mb-4">Application Info</h2>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Applied For</p>
                        <p class="text-sm font-medium text-gray-900">{{ $application->jobListing->title }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Company</p>
                        <p class="text-sm font-medium text-gray-900">{{ $application->jobListing->company_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-0.5">Applied Date</p>
                        <p class="text-sm font-medium text-gray-900">{{ $application->applied_at->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 mb-1">Current Status</p>
                        @if($application->status === 'interviewing')
                            <span class="badge-interviewing">Interviewing</span>
                        @elseif($application->status === 'applied')
                            <span class="badge-applied">Applied</span>
                        @elseif($application->status === 'accepted')
                            <span class="badge-accepted">Accepted</span>
                        @else
                            <span class="badge-closed">{{ ucfirst($application->status) }}</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Update Status --}}
            <div class="card">
                <h2 class="text-sm font-semibold text-gray-900 mb-3">Update Status</h2>
                <form method="POST" action="{{ route('applications.status', $application) }}">
                    @csrf @method('PATCH')
                    <select name="status"
                            class="w-full border border-gray-200 rounded-xl text-sm px-3 py-2 text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-100 mb-3">
                        <option value="applied" {{ $application->status === 'applied' ? 'selected' : '' }}>Applied</option>
                        <option value="reviewing" {{ $application->status === 'reviewing' ? 'selected' : '' }}>Reviewing</option>
                        <option value="interviewing" {{ $application->status === 'interviewing' ? 'selected' : '' }}>Interviewing</option>
                        <option value="accepted" {{ $application->status === 'accepted' ? 'selected' : '' }}>Accepted</option>
                        <option value="rejected" {{ $application->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="closed" {{ $application->status === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                    <button type="submit" class="btn-primary w-full text-center">
                        Update Status
                    </button>
                </form>
            </div>

        </div>
    </div>

</x-app-layout>