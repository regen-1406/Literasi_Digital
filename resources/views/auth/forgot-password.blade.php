<x-layouts.auth title="Reset Password — TalentFlow">

    <div class="mb-8">
        <a href="{{ route('login') }}" class="flex items-center gap-1 text-sm text-gray-500 hover:text-gray-700 mb-6 transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Back to login
        </a>
        <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center mb-4">
            <i data-lucide="lock" class="w-6 h-6 text-blue-600"></i>
        </div>
        <h1 class="text-2xl font-black text-gray-900 mb-1">Forgot password?</h1>
        <p class="text-gray-500 text-sm">No worries, we'll send you reset instructions.</p>
    </div>

    @if (session('status'))
        <div class="mb-4 flex items-center gap-2 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm">
            <i data-lucide="check-circle" class="w-4 h-4 flex-shrink-0"></i>
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
            <div class="relative">
                <i data-lucide="mail" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required autofocus
                    placeholder="you@example.com"
                    class="w-full pl-10 pr-4 py-3 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('email') border-red-300 @enderror"
                >
            </div>
            @error('email')
                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl transition-colors text-sm"
        >
            Send Reset Link
        </button>
    </form>

    <p class="text-center text-sm text-gray-500 mt-6">
        Remember your password?
        <a href="{{ route('login') }}" class="text-blue-600 font-semibold hover:underline">Sign in</a>
    </p>

</x-layouts.auth>