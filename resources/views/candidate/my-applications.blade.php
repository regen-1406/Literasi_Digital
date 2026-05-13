<x-app-layout title="My Applications">

    <div class="flex items-start justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">My Applications</h1>
            <p class="text-gray-500 text-sm mt-1">Track all your job applications in one place.</p>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl flex items-center gap-2">
        <i data-lucide="check-circle" class="w-4 h-4"></i>
        {{ session('success') }}
    </div>
    @endif

    {{-- Table --}}
    <div class="card p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="text-left text-xs font-semibold text-gray-500 px-6 py-4 uppercase tracking-wide">Job</th>
                        <th class="text-left text-xs font-semibold text-gray-500 px-6 py-4 uppercase tracking-wide">Company</th>
                        <th class="text-left text-xs font-semibold text-gray-500 px-6 py-4 uppercase tracking-wide">Match Score</th>
                        <th class="text-left text-xs font-semibold text-gray-500 px-6 py-4 uppercase tracking-wide">Status</th>
                        <th class="text-left text-xs font-semibold text-gray-500 px-6 py-4 uppercase tracking-wide">Applied</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($applications as $application)
                    <tr class="hover:bg-gray-50 transition-colors">

                        {{-- Job --}}
                        <td class="px-6 py-4">
                            <a href="{{ route('jobs.show', $application->jobListing) }}"
                               class="text-sm font-semibold text-gray-900 hover:text-blue-600">
                                {{ $application->jobListing->title }}
                            </a>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $application->jobListing->location }}</p>
                        </td>

                        {{-- Company --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-7 h-7 bg-blue-50 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <span class="text-blue-600 font-bold text-xs">
                                        {{ strtoupper(substr($application->jobListing->company_name, 0, 1)) }}
                                    </span>
                                </div>
                                <span class="text-sm text-gray-600">{{ $application->jobListing->company_name }}</span>
                            </div>
                        </td>

                        {{-- Match Score --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2 min-w-28">
                                <div class="flex-1 bg-gray-100 rounded-full h-1.5">
                                    <div class="h-1.5 rounded-full"
                                         style="width: {{ $application->match_score }}%;
                                                background-color: {{ $application->match_score >= 80 ? '#22c55e' : ($application->match_score >= 50 ? '#f59e0b' : '#ef4444') }}">
                                    </div>
                                </div>
                                <span class="text-sm font-semibold"
                                      style="color: {{ $application->match_score >= 80 ? '#16a34a' : ($application->match_score >= 50 ? '#d97706' : '#ef4444') }}">
                                    {{ $application->match_score }}%
                                </span>
                            </div>
                        </td>

                        {{-- Status --}}
                        <td class="px-6 py-4">
                            @if($application->status === 'interviewing')
                                <span class="badge-interviewing">Interviewing</span>
                            @elseif($application->status === 'applied')
                                <span class="badge-applied">Applied</span>
                            @elseif($application->status === 'reviewing')
                                <span class="badge-reviewing">Reviewing</span>
                            @elseif($application->status === 'accepted')
                                <span class="badge-accepted">Accepted</span>
                            @else
                                <span class="badge-closed">{{ ucfirst($application->status) }}</span>
                            @endif
                        </td>

                        {{-- Applied Date --}}
                        <td class="px-6 py-4">
                            <span class="text-sm text-gray-400">
                                {{ $application->applied_at->format('M d, Y') }}
                            </span>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                                    <i data-lucide="file-text" class="w-5 h-5 text-gray-400"></i>
                                </div>
                                <p class="text-gray-500 text-sm font-medium">No applications yet</p>
                                <a href="{{ route('jobs.index') }}" class="btn-primary text-sm">
                                    Browse Jobs
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($applications->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 flex items-center justify-between">
            <p class="text-sm text-gray-500">
                Showing {{ $applications->firstItem() }} to {{ $applications->lastItem() }}
                of {{ $applications->total() }} applications
            </p>
            <div class="flex items-center gap-1">
                @if($applications->onFirstPage())
                    <span class="px-3 py-1.5 text-sm text-gray-300 border border-gray-100 rounded-lg cursor-not-allowed">Previous</span>
                @else
                    <a href="{{ $applications->previousPageUrl() }}" class="px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50">Previous</a>
                @endif

                @foreach($applications->getUrlRange(1, $applications->lastPage()) as $page => $url)
                    <a href="{{ $url }}" class="px-3 py-1.5 text-sm rounded-lg border {{ $page == $applications->currentPage() ? 'bg-blue-600 text-white border-blue-600' : 'text-gray-600 border-gray-200 hover:bg-gray-50' }}">
                        {{ $page }}
                    </a>
                @endforeach

                @if($applications->hasMorePages())
                    <a href="{{ $applications->nextPageUrl() }}" class="px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50">Next</a>
                @else
                    <span class="px-3 py-1.5 text-sm text-gray-300 border border-gray-100 rounded-lg cursor-not-allowed">Next</span>
                @endif
            </div>
        </div>
        @endif

    </div>

</x-app-layout>