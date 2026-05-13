<x-app-layout title="Post a New Job">

    <div class="max-w-2xl mx-auto">

        <div class="mb-6">
            <a href="{{ route('jobs.index') }}" class="flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Back to Jobs
            </a>
        </div>

        <div class="card">
            <h1 class="text-xl font-bold text-gray-900 mb-6">Post a New Job</h1>

            <form method="POST" action="{{ route('jobs.store') }}" class="space-y-5">
                @csrf

                {{-- Title --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Job Title</label>
                    <input type="text" name="title" value="{{ old('title') }}"
                           placeholder="e.g. Senior Frontend Engineer"
                           class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-300 @error('title') border-red-300 @enderror">
                    @error('title')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Company & Location --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Company Name</label>
                        <input type="text" name="company_name" value="{{ old('company_name') }}"
                               placeholder="e.g. TechCorp Inc."
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Location</label>
                        <input type="text" name="location" value="{{ old('location') }}"
                               placeholder="e.g. San Francisco, CA"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-300">
                    </div>
                </div>

                {{-- Type & Salary --}}
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Job Type</label>
                        <select name="type"
                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100">
                            <option value="full-time">Full-time</option>
                            <option value="part-time">Part-time</option>
                            <option value="contract">Contract</option>
                            <option value="remote">Remote</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Salary Min (k)</label>
                        <input type="text" name="salary_min" value="{{ old('salary_min') }}"
                               placeholder="e.g. 140"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Salary Max (k)</label>
                        <input type="text" name="salary_max" value="{{ old('salary_max') }}"
                               placeholder="e.g. 180"
                               class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100">
                    </div>
                </div>

                {{-- Description --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Job Description</label>
                    <textarea name="description" rows="5"
                              placeholder="Describe the role, responsibilities, and what you're looking for..."
                              class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 resize-none">{{ old('description') }}</textarea>
                </div>

                {{-- Responsibilities --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Requirements
                        <span class="text-gray-400 font-normal">(separate with comma)</span>
                    </label>
                    <textarea name="responsibilities" rows="3"
                              placeholder="e.g. 5+ years experience, React expertise, API integration"
                              class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-100 resize-none">{{ old('responsibilities') }}</textarea>
                </div>

                {{-- Skills --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Required Skills</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($skills as $skill)
                        <label class="flex items-center gap-1.5 cursor-pointer">
                            <input type="checkbox" name="skills[]" value="{{ $skill->id }}"
                                   {{ in_array($skill->id, old('skills', [])) ? 'checked' : '' }}
                                   class="text-blue-600 rounded">
                            <span class="text-sm text-gray-600">{{ $skill->name }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Submit --}}
                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="btn-primary px-8">
                        Post Job
                    </button>
                    <a href="{{ route('jobs.index') }}" class="btn-ghost">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>

</x-app-layout>