<x-app-layout title="My Skills">

    <div class="max-w-2xl mx-auto">

        <div class="mb-6">
            <a href="{{ route('settings.index') }}"
               class="flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Back to Settings
            </a>
        </div>

        <div class="card">
            <h1 class="text-xl font-bold text-gray-900 mb-1">My Skills</h1>
            <p class="text-gray-500 text-sm mb-6">
                Add your skills so recruiters can find you and calculate your match score.
            </p>

            @if(session('success'))
            <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl flex items-center gap-2">
                <i data-lucide="check-circle" class="w-4 h-4"></i>
                {{ session('success') }}
            </div>
            @endif

            {{-- Current Skills --}}
            @if($candidate->skills->count() > 0)
            <div class="mb-6">
                <p class="text-sm font-medium text-gray-700 mb-3">Your current skills:</p>
                <div class="flex flex-wrap gap-2">
                    @foreach($candidate->skills as $skill)
                    <div class="flex items-center gap-1.5 bg-blue-50 text-blue-700 text-sm font-medium px-3 py-1.5 rounded-full border border-blue-100">
                        {{ $skill->name }}
                        <form method="POST" action="{{ route('candidate.skills.remove', $skill) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-blue-400 hover:text-red-500 transition-colors ml-1">
                                <i data-lucide="x" class="w-3 h-3"></i>
                            </button>
                        </form>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Add Skills Form --}}
            <form method="POST" action="{{ route('candidate.skills.update') }}">
                @csrf

                <p class="text-sm font-medium text-gray-700 mb-3">Select skills to add:</p>

                {{-- Group by Category --}}
                @foreach($skills->groupBy('category') as $category => $categorySkills)
                <div class="mb-4">
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">
                        {{ $category }}
                    </p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($categorySkills as $skill)
                        @php
                            $hasSkill = $candidate->skills->contains('id', $skill->id);
                        @endphp
                        <label class="flex items-center gap-1.5 cursor-pointer">
                            <input type="checkbox"
                                   name="skills[]"
                                   value="{{ $skill->id }}"
                                   {{ $hasSkill ? 'checked' : '' }}
                                   class="text-blue-600 rounded">
                            <span class="text-sm {{ $hasSkill ? 'text-blue-600 font-medium' : 'text-gray-600' }}">
                                {{ $skill->name }}
                            </span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endforeach

                <div class="pt-4 border-t border-gray-100 mt-4">
                    <button type="submit" class="btn-primary">
                        Save Skills
                    </button>
                </div>

            </form>
        </div>
    </div>

</x-app-layout>