<x-app-layout title="Settings">

    <div class="max-w-2xl mx-auto">

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Settings</h1>
            <p class="text-gray-500 text-sm mt-1">Manage your account preferences.</p>
        </div>

        @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl flex items-center gap-2">
            <i data-lucide="check-circle" class="w-4 h-4"></i>
            {{ session('success') }}
        </div>
        @endif

        {{-- Profile Settings --}}
        <div class="card mb-4">
            <h2 class="text-sm font-semibold text-gray-900 mb-5 flex items-center gap-2">
                <i data-lucide="user" class="w-4 h-4 text-blue-500"></i>
                Profile Information
            </h2>
            <form method="POST" action="{{ route('settings.update') }}" class="space-y-4">
                @csrf
                @method('PATCH')

                {{-- Avatar --}}
                <div class="flex items-center gap-4 mb-5">
                    <div class="w-16 h-16 bg-blue-100 rounded-2xl flex items-center justify-center">
                        <span class="text-blue-600 font-bold text-xl">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900">{{ $user->name }}</p>
                        <p class="text-xs text-gray-400 capitalize">{{ $user->role }} Account</p>
                        <button type="button" class="text-xs text-blue-600 hover:underline mt-1">
                            Change avatar
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-300 @error('name') border-red-300 @enderror">
                        @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-300 @error('email') border-red-300 @enderror">
                        @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn-primary">Save Changes</button>
            </form>
        </div>

        {{-- Password --}}
        <div class="card mb-4">
            <h2 class="text-sm font-semibold text-gray-900 mb-5 flex items-center gap-2">
                <i data-lucide="lock" class="w-4 h-4 text-blue-500"></i>
                Change Password
            </h2>
            <form method="POST" action="{{ route('settings.update') }}" class="space-y-4">
                @csrf
                @method('PATCH')
                <input type="hidden" name="name" value="{{ $user->name }}">
                <input type="hidden" name="email" value="{{ $user->email }}">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">New Password</label>
                    <input type="password" name="password"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100">
                </div>
                @error('password')
                <p class="text-red-500 text-xs">{{ $message }}</p>
                @enderror

                <button type="submit" class="btn-primary">Update Password</button>
            </form>
        </div>

        @if(auth()->user()->isCandidate())
        <div class="card mb-4">
            <h2 class="text-sm font-semibold text-gray-900 mb-3 flex items-center gap-2">
                <i data-lucide="code-2" class="w-4 h-4 text-blue-500"></i>
                Skills & Expertise
            </h2>
            <p class="text-xs text-gray-400 mb-4">
                Manage your skills to improve your match score with job listings.
            </p>
            <a href="{{ route('candidate.skills.index') }}" class="btn-primary text-sm">
                Manage My Skills
            </a>
        </div>
        @endif

        {{-- Danger Zone --}}
        <div class="card border border-red-100">
            <h2 class="text-sm font-semibold text-red-500 mb-3 flex items-center gap-2">
                <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                Danger Zone
            </h2>
            <p class="text-xs text-gray-400 mb-4">
                Once you delete your account, all data will be permanently removed.
            </p>
            <button type="button"
                    onclick="confirm('Are you sure? This cannot be undone.')"
                    class="text-sm text-red-500 border border-red-200 px-4 py-2 rounded-xl hover:bg-red-50 transition-colors">
                Delete Account
            </button>
        </div>

    </div>

</x-app-layout>