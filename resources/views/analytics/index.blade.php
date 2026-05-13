<x-app-layout title="Analytics">

    {{-- Header --}}
    <div class="flex items-start justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Platform Analytics</h1>
            <p class="text-gray-500 text-sm mt-1">Real-time overview of TalentFlow ecosystem.</p>
        </div>
        <div class="flex items-center gap-2">
            <button class="btn-ghost flex items-center gap-2 text-sm">
                <i data-lucide="calendar" class="w-4 h-4"></i>
                Last 30 Days
            </button>
            <button class="btn-primary flex items-center gap-2 text-sm">
                <i data-lucide="download" class="w-4 h-4"></i>
                Export Report
            </button>
        </div>
    </div>

    {{-- Metric Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

        <div class="card">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Total Users</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">
                        {{ number_format($totalUsers) }}
                    </p>
                    <p class="text-xs text-green-500 font-medium mt-2 flex items-center gap-1">
                        <i data-lucide="trending-up" class="w-3 h-3"></i>
                        +12.5% vs last month
                    </p>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="users" class="w-5 h-5 text-blue-500"></i>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Active Jobs</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">
                        {{ number_format($activeJobs) }}
                    </p>
                    <p class="text-xs text-green-500 font-medium mt-2 flex items-center gap-1">
                        <i data-lucide="trending-up" class="w-3 h-3"></i>
                        +4.2% vs last month
                    </p>
                </div>
                <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="briefcase" class="w-5 h-5 text-purple-500"></i>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Applications Processed</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">
                        {{ number_format($totalProcessed) }}
                    </p>
                    <p class="text-xs text-green-500 font-medium mt-2 flex items-center gap-1">
                        <i data-lucide="trending-up" class="w-3 h-3"></i>
                        +18.1% vs last month
                    </p>
                </div>
                <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-5 h-5 text-green-500"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Chart + Action Required --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">

        {{-- Chart --}}
        <div class="card lg:col-span-2">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-base font-semibold text-gray-900">User Growth & Engagement</h2>
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-1.5">
                        <div class="w-2.5 h-2.5 bg-blue-500 rounded-full"></div>
                        <span class="text-xs text-gray-500">New Users</span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <div class="w-2.5 h-2.5 bg-green-500 rounded-full"></div>
                        <span class="text-xs text-gray-500">Active Daily</span>
                    </div>
                </div>
            </div>
            <canvas id="analyticsChart" height="120"></canvas>
        </div>

        {{-- Action Required --}}
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-semibold text-gray-900">Action Required</h2>
                <span class="bg-red-100 text-red-600 text-xs font-semibold px-2.5 py-1 rounded-full">
                    3 Flags
                </span>
            </div>
            <p class="text-xs text-gray-400 mb-4">Content awaiting moderation review.</p>

            <div class="space-y-4">

                <div class="p-3 border border-gray-100 rounded-xl">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-semibold text-red-500">Spam Report</span>
                        <span class="text-xs text-gray-400">2h ago</span>
                    </div>
                    <p class="text-sm font-medium text-gray-900 mb-0.5">Senior Dev — Crypto Startup</p>
                    <p class="text-xs text-gray-400 mb-3">
                        Reported by 5 users for misleading salary information...
                    </p>
                    <div class="flex items-center gap-2">
                        <button class="btn-ghost text-xs py-1 px-3">Review</button>
                        <button class="btn-ghost text-xs py-1 px-3">Dismiss</button>
                    </div>
                </div>

                <div class="p-3 border border-gray-100 rounded-xl">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs font-semibold text-yellow-500">Incomplete Profile</span>
                        <span class="text-xs text-gray-400">5h ago</span>
                    </div>
                    <p class="text-sm font-medium text-gray-900 mb-0.5">TechCorp Enterprise</p>
                    <p class="text-xs text-gray-400 mb-3">Company profile missing key information...</p>
                    <div class="flex items-center gap-2">
                        <button class="btn-ghost text-xs py-1 px-3">Review</button>
                    </div>
                </div>

            </div>
        </div>

    </div>

    {{-- Recent Users Table --}}
    <div class="card p-0 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-900">Recent Users</h2>
            <a href="#" class="text-sm text-blue-600 font-medium hover:underline">View All Users</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-50">
                        <th class="text-left text-xs font-semibold text-gray-500 px-6 py-3 uppercase tracking-wide">User</th>
                        <th class="text-left text-xs font-semibold text-gray-500 px-6 py-3 uppercase tracking-wide">Role</th>
                        <th class="text-left text-xs font-semibold text-gray-500 px-6 py-3 uppercase tracking-wide">Status</th>
                        <th class="text-left text-xs font-semibold text-gray-500 px-6 py-3 uppercase tracking-wide">Joined Date</th>
                        <th class="text-right text-xs font-semibold text-gray-500 px-6 py-3 uppercase tracking-wide">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($recentUsers as $user)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <span class="text-blue-600 text-xs font-semibold">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-gray-600 capitalize">{{ $user->role }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="badge-applied">Active</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-gray-500">
                                {{ $user->created_at->format('M d, Y') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button class="text-gray-400 hover:text-gray-600">
                                <i data-lucide="more-vertical" class="w-4 h-4"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400 text-sm">
                            No users found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Chart Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('analyticsChart').getContext('2d');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($chartData['labels']),
                    datasets: [
                        {
                            label: 'New Users',
                            data: @json($chartData['newUsers']),
                            borderColor: '#3b82f6',
                            borderWidth: 2.5,
                            backgroundColor: 'rgba(59,130,246,0.08)',
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#3b82f6',
                            pointRadius: 3,
                        },
                        {
                            label: 'Active Daily',
                            data: @json($chartData['activeDaily']),
                            borderColor: '#22c55e',
                            borderWidth: 2.5,
                            backgroundColor: 'transparent',
                            fill: false,
                            tension: 0.4,
                            pointBackgroundColor: '#22c55e',
                            pointRadius: 3,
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
                            grid: { color: '#f3f4f6' },
                            ticks: { color: '#9ca3af', font: { size: 11 } }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: '#9ca3af', font: { size: 11 } }
                        }
                    }
                }
            });
        });
    </script>

</x-app-layout>