@php
    $websiteUrl = $company->website
        ? (\Illuminate\Support\Str::startsWith($company->website, ['http://', 'https://']) ? $company->website : 'https://' . $company->website)
        : null;

    $currentTab = request('tab', 'vacancies') === 'applications' ? 'applications' : 'vacancies';
@endphp

<x-app-layout>
    <x-slot name="header">

        <div class="flex flex-wrap items-center justify-between gap-4">
            @if(auth()->user()->role === 'admin')
            <div class="flex items-center gap-4">
                <a href="{{ route('companies.index') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 hover:text-blue-600 rounded-lg border border-slate-200 hover:border-blue-300 shadow-2xs transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    <span>{{ __('Back') }}</span>
                </a>

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $company->name }}
                </h2>
            </div>

            @endif
                <div class="flex items-center gap-2.5">

                    @if(auth()->user()->role === 'admin')
                    <a href="{{ route('companies.edit', $company) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-emerald-50 hover:text-emerald-700 rounded-lg border border-slate-200 hover:border-emerald-200 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-emerald-600">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                        </svg>
                        <span>{{ __('edit') }}</span>
                    </a>
                    @else

                        <a href="{{ route('mycompany.edit', $company) }}"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-emerald-50 hover:text-emerald-700 rounded-lg border border-slate-200 hover:border-emerald-200 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-emerald-600">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                            <span>{{ __('edit') }}</span>
                        </a>

                    @endif


                    @if(auth()->user()->role === 'admin')

                    <form method="POST" action="{{ route('companies.destroy', $company) }}" class="inline">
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
            @endif
        </div>
    </x-slot>

    <x-popup />

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- 1. Company Details Card -->
            <div class="bg-white border border-slate-200/90 hover:border-blue-200 shadow-sm rounded-xl p-6 transition-colors">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-5 border-b border-slate-100">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-slate-400">{{ __('Company Profile') }}</p>
                        <h3 class="text-xl font-semibold text-slate-800 mt-0.5">{{ $company->name ?: __('No company name yet') }}</h3>
                    </div>
                </div>

                @if(!$company->name && !$company->email && !$company->website && !$company->address)
                    <div class="border border-dashed border-slate-300 rounded-xl p-6 text-center text-sm font-medium text-slate-500">
                        {{ __('No company details available yet.') }}
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
                        <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/70">
                            <span class="block text-xs font-medium text-slate-500 mb-1">{{ __('Company Name') }}</span>
                            @if($company->name)
                                <span class="font-semibold text-slate-800">{{ $company->name }}</span>
                            @else
                                <span class="text-slate-400">{{ __('No company name yet') }}</span>
                            @endif
                        </div>

                        <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/70">
                            <span class="block text-xs font-medium text-slate-500 mb-1">{{ __('Company Email') }}</span>
                            @if($company->email)
                                <a href="mailto:{{ $company->email }}" class="font-medium text-slate-800 hover:text-blue-600 transition-colors">
                                    {{ $company->email }}
                                </a>
                            @else
                                <span class="text-slate-400">{{ __('No email yet') }}</span>
                            @endif
                        </div>

                        <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/70">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="text-xs font-medium text-slate-500">{{ __('Company Website') }}</span>
                                <span class="text-[11px] font-medium text-blue-700 bg-blue-50 border border-blue-200/80 px-2 py-0.5 rounded-md">
                                    {{ __('Website Link') }}
                                </span>
                            </div>

                            @if($websiteUrl)
                                <a href="{{ $websiteUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 font-medium text-blue-600 hover:text-blue-700 underline underline-offset-2 break-all transition-colors">
                                    <span>{{ $company->website }}</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.8" stroke="currentColor" class="w-4 h-4 shrink-0">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                                    </svg>
                                </a>
                            @else
                                <span class="text-slate-400">{{ __('No website yet') }}</span>
                            @endif
                        </div>

                        <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/70">
                            <span class="block text-xs font-medium text-slate-500 mb-1">{{ __('Company Address') }}</span>
                            @if($company->address)
                                <span class="font-medium text-slate-800">{{ $company->address }}</span>
                            @else
                                <span class="text-slate-400">{{ __('No address yet') }}</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <!-- 2. Single Select Synced With URL -->
            @if(auth()->user()->role === 'admin')
            <div class="bg-white border border-slate-200/90 shadow-sm rounded-xl p-4 sm:p-5 flex flex-wrap items-center justify-between gap-4">
                <div class="relative">
                    <select aria-label="Select section"
                            onchange="window.location.href = this.options[this.selectedIndex].dataset.url;"
                            class="appearance-none rounded-lg border border-slate-200 bg-slate-50/90 py-1.5 ps-3 pe-8 text-xs sm:text-sm font-medium text-slate-700 shadow-2xs transition hover:border-blue-300 hover:bg-white focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer">
                        <option value="vacancies"
                                data-url="{{ route('companies.show', ['company' => $company, 'tab' => 'vacancies']) }}"
                                {{ $currentTab === 'vacancies' ? 'selected' : '' }}>
                            {{ __('Job Vacancies') }}
                        </option>
                        <option value="applications"
                                data-url="{{ route('companies.show', ['company' => $company, 'tab' => 'applications']) }}"
                                {{ $currentTab === 'applications' ? 'selected' : '' }}>
                            {{ __('Job Applications') }}
                        </option>
                    </select>

                    <span class="pointer-events-none absolute inset-y-0 end-2.5 flex items-center text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                            <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                        </svg>
                    </span>
                </div>

                <span class="text-xs font-medium text-slate-500">
                    {{ $currentTab === 'applications' ? __('Job Applications Section') : __('Job Vacancies Section') }}
                </span>
            </div>

            <!-- 3. Dynamic Section Based on URL "tab" -->
            @if ($currentTab === 'applications')
                <div class="space-y-4">
                    @forelse ($company->jobApplications as $jobApplication)
                        <div class="bg-white border border-slate-200/90 hover:border-blue-200 shadow-sm rounded-xl p-5 transition-colors">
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
            @else
                <div class="space-y-4">
                    @forelse ($company->jobVacancies as $jobvacancy)
                        <div class="bg-white border border-slate-200/90 hover:border-blue-200 shadow-sm rounded-xl p-5 space-y-3 transition-colors">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h4 class="text-base sm:text-lg font-semibold text-slate-800">
                                    {{ $jobvacancy->title }}
                                </h4>
                                <span class="text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200/80 px-2.5 py-1 rounded-lg">
                                    {{ $jobvacancy->salary }}
                                </span>
                            </div>

                            <p class="text-sm text-slate-600 leading-relaxed">
                                {{ $jobvacancy->description }}
                            </p>

                            <div class="text-xs font-medium text-slate-500 pt-1">
                                {{ __('Job Location') }}: <span class="text-slate-700">{{ $jobvacancy->location }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="bg-white border border-dashed border-slate-300 rounded-xl p-8 text-center">
                            <p class="text-sm font-semibold text-slate-600">
                                {{ __('There is no job vacancy yet.') }}
                            </p>
                        </div>
                    @endforelse
                </div>
            @endif
        </div>
        @endif
    </div>


</x-app-layout>