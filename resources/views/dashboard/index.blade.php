<x-app-layout title="Dashboard">

    {{-- Header --}}
    <div class="flex items-start justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Welcome back, {{ explode(' ', auth()->user()->name)[0] }} 👋
            </h1>
            <p class="text-gray-500 text-sm mt-1">Here is what's happening with your job postings today.</p>
        </div>
        <button class="flex items-center gap-2 text-sm text-gray-500 border border-gray-200 rounded-xl px-4 py-2 hover:bg-gray-50">
            <i data-lucide="calendar" class="w-4 h-4"></i>
            Last 30 Days
        </button>
    </div>

    {{-- Metric Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

        {{-- Active Jobs --}}
        <div class="card">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Active Jobs</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $activeJobs }}</p>
                    <p class="text-xs text-green-500 font-medium mt-2 flex items-center gap-1">
                        <i data-lucide="trending-up" class="w-3 h-3"></i>
                        +12% vs last month
                    </p>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="briefcase" class="w-5 h-5 text-blue-500"></i>
                </div>
            </div>
        </div>

        {{-- Total Applicants --}}
        <div class="card">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Applicants</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($totalApplicants) }}</p>
                    <p class="text-xs text-green-500 font-medium mt-2 flex items-center gap-1">
                        <i data-lucide="trending-up" class="w-3 h-3"></i>
                        +8.4% vs last month
                    </p>
                </div>
                <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="users" class="w-5 h-5 text-green-500"></i>
                </div>
            </div>
        </div>

        {{-- Pending Interviews --}}
        <div class="card">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Pending Interviews</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $pendingInterviews }}</p>
                    <p class="text-xs text-red-500 font-medium mt-2 flex items-center gap-1">
                        <i data-lucide="trending-down" class="w-3 h-3"></i>
                        -2% vs last month
                    </p>
                </div>
                <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="calendar-clock" class="w-5 h-5 text-orange-500"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Chart + Recent Applicants --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        {{-- Application Growth Chart --}}
        <div class="card lg:col-span-2">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-base font-semibold text-gray-900">Application Growth</h2>
                <button class="text-gray-400 hover:text-gray-600">
                    <i data-lucide="more-horizontal" class="w-5 h-5"></i>
                </button>
            </div>
            <canvas id="applicationChart" height="120"></canvas>
            <div class="flex items-center gap-6 mt-4 justify-center">
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 bg-blue-600 rounded-full"></div>
                    <span class="text-xs text-gray-500">Current Week</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-3 h-3 border-2 border-green-500 rounded-full"></div>
                    <span class="text-xs text-gray-500">Previous Week</span>
                </div>
            </div>
        </div>

        {{-- Recent Applicants --}}
        <div class="card">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-base font-semibold text-gray-900">Recent Applicants</h2>
                <a href="{{ route('applications.index') }}" class="text-xs text-blue-600 font-medium hover:underline">
                    View All
                </a>
            </div>

            <div class="space-y-4">
                @forelse($recentApplicants as $application)
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-blue-600 text-sm font-semibold">
                            {{ strtoupper(substr($application->candidate->user->name, 0, 1)) }}
                        </span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-900 truncate">
                            {{ $application->candidate->user->name }}
                        </p>
                        <p class="text-xs text-gray-400 truncate">
                            {{ $application->candidate->headline }}
                        </p>
                        <div class="mt-1">
                            @if($application->status === 'interviewing')
                                <span class="badge-interviewing">Interviewing</span>
                            @elseif($application->status === 'applied')
                                <span class="badge-applied">New</span>
                            @else
                                <span class="badge-closed">{{ ucfirst($application->status) }}</span>
                            @endif
                            <span class="text-xs text-gray-400 ml-1">
                                {{ $application->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-gray-300 flex-shrink-0"></i>
                </div>
                @empty
                <p class="text-sm text-gray-400 text-center py-4">No applicants yet.</p>
                @endforelse
            </div>

            @if($recentApplicants->count() > 0)
            <div class="mt-5 pt-4 border-t border-gray-100">
                <a href="{{ route('applications.index') }}"
                   class="block text-center text-sm text-blue-600 font-medium hover:underline">
                    Review All Candidates
                </a>
            </div>
            @endif
        </div>

    </div>

    {{-- Chart.js Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('applicationChart').getContext('2d');

            const gradient = ctx.createLinearGradient(0, 0, 0, 300);
            gradient.addColorStop(0, 'rgba(37, 99, 235, 0.15)');
            gradient.addColorStop(1, 'rgba(37, 99, 235, 0)');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($chartData['labels']),
                    datasets: [
                        {
                            label: 'Current Week',
                            data: @json($chartData['currentWeek']),
                            borderColor: '#2563eb',
                            borderWidth: 3,
                            backgroundColor: gradient,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#2563eb',
                            pointRadius: 4,
                            pointHoverRadius: 6,
                        },
                        {
                            label: 'Previous Week',
                            data: @json($chartData['previousWeek']),
                            borderColor: '#22c55e',
                            borderWidth: 2,
                            borderDash: [6, 4],
                            backgroundColor: 'transparent',
                            fill: false,
                            tension: 0.4,
                            pointBackgroundColor: '#22c55e',
                            pointRadius: 3,
                            pointHoverRadius: 5,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#111827',
                            titleColor: '#f9fafb',
                            bodyColor: '#d1d5db',
                            padding: 10,
                            cornerRadius: 8,
                        }
                    },
                    scales: {
                        y: {
                            min: 0,
                            max: 400,
                            grid: {
                                color: '#f3f4f6',
                                drawBorder: false,
                            },
                            ticks: {
                                color: '#9ca3af',
                                font: { size: 11 },
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: {
                                color: '#9ca3af',
                                font: { size: 11 },
                            }
                        }
                    }
                }
            });
        });
    </script>

</x-app-layout>