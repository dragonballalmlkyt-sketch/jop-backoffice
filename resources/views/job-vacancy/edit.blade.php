@php
    $jobTypes = ['full-time', 'contract', 'Remote', 'hybrid'];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('job-vacancies.index') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 hover:text-blue-600 rounded-lg border border-slate-200 hover:border-blue-300 shadow-2xs transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    <span>{{ __('Back') }}</span>
                </a>

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Edit Job Vacancy') }}
                </h2>
            </div>
        </div>
    </x-slot>

    <x-popup />

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('job-vacancies.update', $job_vacancy) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="bg-white border border-slate-200/90 hover:border-blue-300 shadow-sm hover:shadow-md rounded-xl p-6 transition-all duration-200">
                    <div class="pb-4 mb-5 border-b border-slate-100">
                        <p class="text-xs font-medium uppercase tracking-wider text-slate-400">{{ __('Vacancy Form') }}</p>
                        <h3 class="text-lg font-semibold text-slate-800 mt-0.5">{{ __('Edit Job Vacancy Details') }}</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Job Title -->
                        <div>
                            <label for="title" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('Job Title') }} <span class="text-red-500">*</span>
                            </label>
                            <input id="title"
                                   type="text"
                                   name="title"
                                   value="{{ old('title', $job_vacancy->title) }}"
                                   required
                                   placeholder="e.g. Backend Laravel Developer"
                                   class="w-full px-3.5 py-2 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-white rounded-lg border border-slate-200/90 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('title')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Company -->
                        <div>
                            <label for="company_id" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('Company') }} <span class="text-red-500">*</span>
                            </label>
                            <select id="company_id"
                                    name="company_id"
                                    required
                                    class="w-full px-3.5 py-2 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-white rounded-lg border border-slate-200/90 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 cursor-pointer">
                                <option value="">{{ __('Select a company') }}</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}" {{ old('company_id', $job_vacancy->company_id) == $company->id ? 'selected' : '' }}>
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('company_id')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Job Category -->
                        <div>
                            <label for="job_category_id" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('Job Category') }} <span class="text-red-500">*</span>
                            </label>
                            <select id="job_category_id"
                                    name="job_category_id"
                                    required
                                    class="w-full px-3.5 py-2 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-white rounded-lg border border-slate-200/90 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 cursor-pointer">
                                <option value="">{{ __('Select a category') }}</option>
                                @foreach ($job_categories as $category)
                                    <option value="{{ $category->id }}" {{ old('job_category_id', $job_vacancy->job_category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('job_category_id')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Job Type (Enum) -->
                        <div>
                            <label for="type" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('Job Type') }} <span class="text-red-500">*</span>
                            </label>
                            <select id="type"
                                    name="type"
                                    required
                                    class="w-full px-3.5 py-2 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-white rounded-lg border border-slate-200/90 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 cursor-pointer">
                                <option value="">{{ __('Select job type') }}</option>
                                @foreach ($jobTypes as $type)
                                    <option value="{{ $type }}" {{ trim((string) old('type', $job_vacancy->type)) === $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                            @error('type')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Location -->
                        <div>
                            <label for="location" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('Location') }} <span class="text-red-500">*</span>
                            </label>
                            <input id="location"
                                   type="text"
                                   name="location"
                                   value="{{ old('location', $job_vacancy->location) }}"
                                   required
                                   placeholder="e.g. Cairo, Egypt"
                                   class="w-full px-3.5 py-2 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-white rounded-lg border border-slate-200/90 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('location')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Salary -->
                        <div>
                            <label for="salary" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('Salary ($)') }} <span class="text-red-500">*</span>
                            </label>
                            <input id="salary"
                                   type="text"
                                   name="salary"
                                   value="{{ old('salary', $job_vacancy->salary) }}"
                                   required
                                   placeholder="e.g. 1500 or $1,500"
                                   class="w-full px-3.5 py-2 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-white rounded-lg border border-slate-200/90 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('salary')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="md:col-span-2">
                            <label for="description" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('Description') }} <span class="text-red-500">*</span>
                            </label>
                            <textarea id="description"
                                      name="description"
                                      rows="4"
                                      required
                                      placeholder="Write job responsibilities, requirements, and details..."
                                      class="w-full px-3.5 py-2 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-white rounded-lg border border-slate-200/90 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('description', $job_vacancy->description) }}</textarea>
                            @error('description')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Submit Actions -->
                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('job-vacancies.index') }}"
                       class="px-4 py-2 text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 rounded-lg border border-slate-200 transition">
                        {{ __('Cancel') }}
                    </a>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-1.5 px-5 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-lg shadow-sm transition cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>{{ __('Update Job Vacancy') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>