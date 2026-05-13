<x-layouts.auth title="Register — TalentFlow">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-2xl font-black text-gray-900 mb-1">Create your account</h1>
        <p class="text-gray-500 text-sm">Join TalentFlow and find your dream job today</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        {{-- Name --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Full Name</label>
            <div class="relative">
                <i data-lucide="user" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required autofocus
                    placeholder="Your full name"
                    class="w-full pl-10 pr-4 py-3 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-300 @enderror"
                >
            </div>
            @error('name')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
            <div class="relative">
                <i data-lucide="mail" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    placeholder="you@example.com"
                    class="w-full pl-10 pr-4 py-3 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('email') border-red-300 @enderror"
                >
            </div>
            @error('email')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Role --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">I am a...</label>
            <div class="grid grid-cols-2 gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="candidate" class="sr-only" checked>
                    <div class="role-option border-2 border-blue-500 bg-blue-50 rounded-xl p-3 text-center transition-colors" id="role-candidate">
                        <i data-lucide="user" class="w-5 h-5 text-blue-600 mx-auto mb-1"></i>
                        <p class="text-xs font-semibold text-blue-700">Job Seeker</p>
                        <p class="text-xs text-gray-400 mt-0.5">Looking for jobs</p>
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="recruiter" class="sr-only" id="radio-recruiter">
                    <div class="role-option border-2 border-gray-200 rounded-xl p-3 text-center transition-colors" id="role-recruiter">
                        <i data-lucide="briefcase" class="w-5 h-5 text-gray-500 mx-auto mb-1"></i>
                        <p class="text-xs font-semibold text-gray-700">Recruiter</p>
                        <p class="text-xs text-gray-400 mt-0.5">Hiring talent</p>
                    </div>
                </label>
            </div>
            @error('role')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
            <div class="relative">
                <i data-lucide="lock" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input
                    type="password"
                    name="password"
                    required
                    placeholder="Min. 8 characters"
                    class="w-full pl-10 pr-4 py-3 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('password') border-red-300 @enderror"
                >
            </div>
            @error('password')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Confirm Password</label>
            <div class="relative">
                <i data-lucide="lock" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input
                    type="password"
                    name="password_confirmation"
                    required
                    placeholder="Repeat your password"
                    class="w-full pl-10 pr-4 py-3 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>
        </div>

        {{-- Terms --}}
        <div class="flex items-start gap-2">
            <input type="checkbox" required class="w-4 h-4 mt-0.5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
            <p class="text-xs text-gray-500">
                I agree to the
                <a href="#" class="text-blue-600 hover:underline">Terms of Service</a>
                and
                <a href="#" class="text-blue-600 hover:underline">Privacy Policy</a>
            </p>
        </div>

        {{-- Submit --}}
        <button
            type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl transition-colors text-sm"
        >
            Create Account
        </button>

    </form>

    {{-- Login Link --}}
    <p class="text-center text-sm text-gray-500 mt-6">
        Already have an account?
        <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">Sign in</a>
    </p>

    {{-- Role Toggle Script --}}
    <script>
        document.querySelectorAll('input[name="role"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                document.getElementById('role-candidate').className = 'role-option border-2 border-gray-200 rounded-xl p-3 text-center transition-colors';
                document.getElementById('role-recruiter').className = 'role-option border-2 border-gray-200 rounded-xl p-3 text-center transition-colors';

                if (this.value === 'candidate') {
                    document.getElementById('role-candidate').className = 'role-option border-2 border-blue-500 bg-blue-50 rounded-xl p-3 text-center transition-colors';
                } else {
                    document.getElementById('role-recruiter').className = 'role-option border-2 border-blue-500 bg-blue-50 rounded-xl p-3 text-center transition-colors';
                }
            });
        });
    </script>

</x-layouts.auth>