<x-app-layout title="Applications">

    {{-- Header --}}
    <div class="flex items-start justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Applicant Management</h1>
            <p class="text-gray-500 text-sm mt-1">Review, evaluate, and manage incoming applications for open roles.</p>
        </div>
        <div class="flex items-center gap-2">
            <button class="btn-ghost flex items-center gap-2">
                <i data-lucide="filter" class="w-4 h-4"></i>
                Filters
            </button>
            <button class="btn-ghost flex items-center gap-2">
                <i data-lucide="download" class="w-4 h-4"></i>
                Export
            </button>
        </div>
    </div>

    {{-- Search & Filter Bar --}}
    <div class="card mb-4">
        <form method="GET" action="{{ route('applications.index') }}"
              class="flex flex-col sm:flex-row gap-3">

            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search candidates..."
                    class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-300"
                >
            </div>

            <select name="status"
                    class="border border-gray-200 rounded-xl text-sm px-3 py-2 bg-gray-50 text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-100">
                <option value="">All Status</option>
                <option value="applied" {{ request('status') === 'applied' ? 'selected' : '' }}>Applied</option>
                <option value="reviewing" {{ request('status') === 'reviewing' ? 'selected' : '' }}>Reviewing</option>
                <option value="interviewing" {{ request('status') === 'interviewing' ? 'selected' : '' }}>Interviewing</option>
                <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Accepted</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
            </select>

            <select name="sort"
                    class="border border-gray-200 rounded-xl text-sm px-3 py-2 bg-gray-50 text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-100">
                <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest First</option>
                <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest First</option>
                <option value="score_high" {{ request('sort') === 'score_high' ? 'selected' : '' }}>Highest Score</option>
                <option value="score_low" {{ request('sort') === 'score_low' ? 'selected' : '' }}>Lowest Score</option>
            </select>

            <button type="submit" class="btn-primary">
                Search
            </button>

            @if(request()->hasAny(['search', 'status', 'sort']))
            <a href="{{ route('applications.index') }}"
               class="btn-ghost flex items-center gap-1">
                <i data-lucide="x" class="w-4 h-4"></i>
                Clear
            </a>
            @endif

        </form>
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
                        <th class="text-left text-xs font-semibold text-gray-500 px-6 py-4 uppercase tracking-wide">
                            Applicant Name
                        </th>
                        <th class="text-left text-xs font-semibold text-gray-500 px-6 py-4 uppercase tracking-wide">
                            Core Skills
                        </th>
                        <th class="text-left text-xs font-semibold text-gray-500 px-6 py-4 uppercase tracking-wide">
                            Match Score
                        </th>
                        <th class="text-left text-xs font-semibold text-gray-500 px-6 py-4 uppercase tracking-wide">
                            Status
                        </th>
                        <th class="text-right text-xs font-semibold text-gray-500 px-6 py-4 uppercase tracking-wide">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($applications as $application)
                    <tr class="hover:bg-gray-50 transition-colors duration-150">

                        {{-- Applicant --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <span class="text-blue-600 font-semibold text-sm">
                                        {{ strtoupper(substr($application->candidate->user->name, 0, 2)) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">
                                        {{ $application->candidate->user->name }}
                                    </p>
                                    <p class="text-xs text-gray-400 mt-0.5">
                                        {{ $application->candidate->headline }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        {{-- Skills --}}
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($application->candidate->skills->take(3) as $skill)
                                <span class="skill-tag">{{ $skill->name }}</span>
                                @endforeach
                                @if($application->candidate->skills->count() > 3)
                                <span class="skill-tag">+{{ $application->candidate->skills->count() - 3 }}</span>
                                @endif
                            </div>
                        </td>

                        {{-- Match Score --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2 min-w-32">
                                <div class="flex-1 bg-gray-100 rounded-full h-1.5">
                                    <div class="h-1.5 rounded-full transition-all duration-500"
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

                        {{-- Status — inline dropdown --}}
                        <td class="px-6 py-4">
                            <form method="POST" action="{{ route('applications.status', $application) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status"
                                        onchange="this.form.submit()"
                                        class="text-xs font-medium border border-gray-200 rounded-lg px-2 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-100 cursor-pointer
                                        {{ $application->status === 'interviewing' ? 'bg-purple-50 text-purple-700 border-purple-200' :
                                           ($application->status === 'applied'      ? 'bg-blue-50 text-blue-700 border-blue-200' :
                                           ($application->status === 'reviewing'    ? 'bg-yellow-50 text-yellow-700 border-yellow-200' :
                                           ($application->status === 'accepted'     ? 'bg-green-50 text-green-700 border-green-200' :
                                                                                      'bg-gray-50 text-gray-500 border-gray-200'))) }}">
                                    <option value="applied"      {{ $application->status === 'applied'      ? 'selected' : '' }}>Applied</option>
                                    <option value="reviewing"    {{ $application->status === 'reviewing'    ? 'selected' : '' }}>Reviewing</option>
                                    <option value="interviewing" {{ $application->status === 'interviewing' ? 'selected' : '' }}>Interviewing</option>
                                    <option value="accepted"     {{ $application->status === 'accepted'     ? 'selected' : '' }}>Accepted</option>
                                    <option value="rejected"     {{ $application->status === 'rejected'     ? 'selected' : '' }}>Rejected</option>
                                    <option value="closed"       {{ $application->status === 'closed'       ? 'selected' : '' }}>Closed</option>
                                </select>
                            </form>
                        </td>

                        {{-- Actions --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">

                                {{-- View Button --}}
                                <a href="{{ route('applications.show', $application) }}"
                                   class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-400 hover:text-blue-600 hover:border-blue-300 transition-colors">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>

                                @if($application->status !== 'closed' && $application->status !== 'rejected')
                                {{-- Reject --}}
                                <form method="POST" action="{{ route('applications.status', $application) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit"
                                            class="btn-ghost text-xs px-3 py-1.5"
                                            onclick="return confirm('Reject this application?')">
                                        Reject
                                    </button>
                                </form>

                                {{-- Accept --}}
                                <form method="POST" action="{{ route('applications.status', $application) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="accepted">
                                    <button type="submit" class="btn-primary text-xs px-3 py-1.5">
                                        Accept
                                    </button>
                                </form>
                                @endif

                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center">
                                    <i data-lucide="users" class="w-5 h-5 text-gray-400"></i>
                                </div>
                                <p class="text-gray-500 text-sm font-medium">No applications found</p>
                                <p class="text-gray-400 text-xs">Try adjusting your search or filters</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($applications->total() > 0)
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