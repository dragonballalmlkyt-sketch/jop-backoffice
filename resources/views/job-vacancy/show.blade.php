@php
    $salaryText = trim((string) ($job_vacancy->salary ?? ''));
    $formattedSalary = $salaryText !== ''
        ? (\Illuminate\Support\Str::startsWith($salaryText, '$') ? $salaryText : '$' . $salaryText)
        : __('Not specified');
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
                    {{ $job_vacancy->title }}
                </h2>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('job-vacancies.edit', $job_vacancy) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-emerald-50 hover:text-emerald-700 rounded-lg border border-slate-200 hover:border-emerald-200 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-emerald-600">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                    </svg>
                    <span>{{ __('edit') }}</span>
                </a>

                <form method="POST" action="{{ route('job-vacancies.destroy', $job_vacancy) }}" class="inline">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-amber-700 bg-amber-50 hover:bg-amber-100 rounded-lg border border-amber-200/90 transition cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-amber-600">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                        </svg>
                        <span>{{ __('archive') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </x-slot>

    <x-popup />

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- 1. Job Vacancy Details Card -->
            <div class="bg-white border border-slate-200/90 hover:border-blue-300 shadow-sm hover:shadow-md rounded-xl p-6 transition-all duration-200">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-5 border-b border-slate-100">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-slate-400">{{ __('Job Vacancy Details') }}</p>
                        <h3 class="text-xl font-semibold text-slate-800 hover:text-blue-600 transition-colors mt-0.5">
                            {{ $job_vacancy->title }}
                        </h3>
                    </div>

                    <span class="inline-flex items-center px-3 py-1 text-xs sm:text-sm font-semibold text-blue-700 bg-blue-50 border border-blue-200/80 rounded-lg">
                        {{ $formattedSalary }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 text-sm">
                    <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/70">
                        <span class="block text-xs font-medium text-slate-500 mb-1">{{ __('Job Title') }}</span>
                        <span class="font-semibold text-slate-800">{{ $job_vacancy->title }}</span>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/70">
                        <span class="block text-xs font-medium text-slate-500 mb-1">{{ __('Company') }}</span>
                        @if($job_vacancy->company)
                            <a href="{{ route('companies.show', $job_vacancy->company) }}"
                               class="font-semibold text-slate-800 hover:text-blue-600 transition-colors">
                                {{ $job_vacancy->company->name }}
                            </a>
                        @else
                            <span class="text-slate-400">{{ __('Not specified') }}</span>
                        @endif
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/70">
                        <span class="block text-xs font-medium text-slate-500 mb-1">{{ __('Salary') }}</span>
                        <span class="font-semibold text-blue-700">{{ $formattedSalary }}</span>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/70">
                        <span class="block text-xs font-medium text-slate-500 mb-1">{{ __('Location') }}</span>
                        <span class="font-medium text-slate-800">{{ $job_vacancy->location ?: __('Not specified') }}</span>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/70">
                        <span class="block text-xs font-medium text-slate-500 mb-1">{{ __('Job Type') }}</span>
                        <span class="font-medium text-slate-800">{{ $job_vacancy->type ?: __('Not specified') }}</span>
                    </div>
                </div>

                @if($job_vacancy->description)
                    <div class="mt-5 pt-5 border-t border-slate-100">
                        <span class="block text-xs font-medium text-slate-500 mb-1.5">{{ __('Description') }}</span>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $job_vacancy->description }}</p>
                    </div>
                @endif
            </div>

            <!-- 2. Job Applications Section -->
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-slate-800">{{ __('Job Applications') }}</h3>
                    <span class="text-xs font-medium text-slate-500">
                        {{ $job_vacancy->jobApplications->count() }} {{ __('applications') }}
                    </span>
                </div>

                @forelse ($job_vacancy->jobApplications as $jobApplication)
                    <div class="bg-white border border-slate-200/90 hover:border-blue-300 shadow-sm hover:shadow-md rounded-xl p-5 transition-all duration-200">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm text-slate-700">
                            <div>
                                <span class="text-xs font-medium text-slate-400 block">{{ __('Job Application ID') }}</span>
                                <span class="font-semibold text-slate-800">#{{ $jobApplication->id }}</span>
                            </div>
                            <div>
                                <span class="text-xs font-medium text-slate-400 block">{{ __('Applicant Name') }}</span>
                                <span class="font-semibold text-slate-800">{{ $jobApplication->applicant_name }}</span>
                            </div>
                            <div>
                                <span class="text-xs font-medium text-slate-400 block">{{ __('Job Vacancy ID') }}</span>
                                <span class="font-semibold text-slate-800">#{{ $jobApplication->job_vacancy_id }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white border border-dashed border-slate-300 rounded-xl p-8 text-center">
                        <p class="text-sm font-semibold text-slate-600">
                            {{ __('There is no job application yet.') }}
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>