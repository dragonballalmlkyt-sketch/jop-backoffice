@php
    $mostAppliedItems = collect($mostApplicationsVacancy ?? []);
    $conversionItems = collect($conversionRate ?? []);
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
        </div>
    </x-slot>

    <x-popup />

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- 1. Overview Card: Active User, Total Jobs, Total Applications -->
            <div class="bg-white border border-slate-200/90 hover:border-blue-300 shadow-sm hover:shadow-md rounded-xl p-6 transition-all duration-200">
                <div class="pb-4 mb-5 border-b border-slate-100">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">{{ __('Overview') }}</p>
                    <h3 class="text-lg font-semibold text-slate-800 mt-0.5">{{ __('Platform Summary') }}</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/70">
                        <span class="block text-xs font-medium text-slate-500 mb-1">{{ __('Active Users') }}</span>
                        <span class="text-2xl font-bold text-slate-800">{{ $activeUsers ?? 0 }}</span>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/70">
                        <span class="block text-xs font-medium text-slate-500 mb-1">{{ __('Total Jobs') }}</span>
                        <span class="text-2xl font-bold text-slate-800">{{ $vacancyCount ?? 0 }}</span>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50/80 border border-slate-200/70">
                        <span class="block text-xs font-medium text-slate-500 mb-1">{{ __('Total Applications') }}</span>
                        <span class="text-2xl font-bold text-blue-600">{{ $ApplicationCount ?? 0 }}</span>
                    </div>
                </div>
            </div>

            <!-- 2. Most Applied Jobs Card -->
            <div class="bg-white border border-slate-200/90 hover:border-blue-300 shadow-sm hover:shadow-md rounded-xl p-6 transition-all duration-200">
                <div class="pb-4 mb-5 border-b border-slate-100">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">{{ __('Performance') }}</p>
                    <h3 class="text-lg font-semibold text-slate-800 mt-0.5">{{ __('Most Applied Jobs') }}</h3>
                </div>

                <div class="space-y-4">
                    @forelse ($mostAppliedItems as $item)
                        @php
                            $jobTitle = data_get($item, 'title') ?? data_get($item, 'job_title') ?? __('Not specified');
                            $companyName = data_get($item, 'company.name') ?? data_get($item, 'company_name') ?? __('Not specified');
                            $totalApps = data_get($item, 'job_applications_count')
                                ?? data_get($item, 'applications_count')
                                ?? data_get($item, 'total_applications')
                                ?? (is_countable(data_get($item, 'jobApplications')) ? count(data_get($item, 'jobApplications')) : 0);
                        @endphp

                        <div class="p-4 rounded-xl bg-slate-50/70 hover:bg-white border border-slate-200/80 hover:border-blue-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-all duration-150">
                            <div class="min-w-0">
                                <h4 class="text-base font-semibold text-slate-800 hover:text-blue-600 truncate transition-colors">
                                    {{ $jobTitle }}
                                </h4>
                                <p class="text-xs sm:text-sm text-slate-500 truncate mt-0.5">
                                    {{ __('Company') }}: <span class="font-medium text-slate-700">{{ $companyName }}</span>
                                </p>
                            </div>

                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs sm:text-sm font-semibold text-blue-700 bg-blue-50 border border-blue-200/80 rounded-lg shrink-0">
                                <span>{{ __('Total Applications') }}:</span>
                                <span>{{ $totalApps }}</span>
                            </span>
                        </div>
                    @empty
                        <div class="border border-dashed border-slate-300 rounded-xl p-8 text-center">
                            <p class="text-sm font-semibold text-slate-600">
                                {{ __('There is no job application data yet.') }}
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- 3. Conversion Rate Card -->
            <div class="bg-white border border-slate-200/90 hover:border-blue-300 shadow-sm hover:shadow-md rounded-xl p-6 transition-all duration-200">
                <div class="pb-4 mb-5 border-b border-slate-100">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">{{ __('Analytics') }}</p>
                    <h3 class="text-lg font-semibold text-slate-800 mt-0.5">{{ __('Conversion Rate') }}</h3>
                </div>

                <div class="space-y-4">
                    @forelse ($conversionItems as $row)
                        @php
                            $convTitle = data_get($row, 'title') ?? data_get($row, 'job_title') ?? __('Not specified');
                            $viewsCount = data_get($row, 'views') ?? data_get($row, 'views_count') ?? 0;
                            $appsCount = data_get($row, 'applications_count')
                                ?? data_get($row, 'job_applications_count')
                                ?? data_get($row, 'applications')
                                ?? 0;
                            $rawRate = data_get($row, 'conversion_rate') ?? data_get($row, 'rate') ?? 0;
                            $formattedRate = is_string($rawRate) && str_contains($rawRate, '%')
                                ? $rawRate
                                : number_format((float) $rawRate, 2) . '%';
                        @endphp

                        <div class="p-4 rounded-xl bg-slate-50/70 hover:bg-white border border-slate-200/80 hover:border-blue-200 flex flex-col md:flex-row md:items-center justify-between gap-4 transition-all duration-150">
                            <div class="min-w-0 flex-1">
                                <h4 class="text-base font-semibold text-slate-800 hover:text-blue-600 truncate transition-colors">
                                    {{ $convTitle }}
                                </h4>
                            </div>

                            <div class="flex flex-wrap items-center gap-3 text-xs sm:text-sm shrink-0">
                                <span class="px-3 py-1 font-medium text-slate-700 bg-white border border-slate-200 rounded-lg">
                                    {{ __('Views') }}: <strong class="font-semibold text-slate-800">{{ $viewsCount }}</strong>
                                </span>

                                <span class="px-3 py-1 font-medium text-slate-700 bg-white border border-slate-200 rounded-lg">
                                    {{ __('Applications') }}: <strong class="font-semibold text-slate-800">{{ $appsCount }}</strong>
                                </span>

                                <span class="px-3 py-1 font-semibold text-blue-700 bg-blue-50 border border-blue-200/80 rounded-lg">
                                    {{ __('Conversion Rate') }}: {{ $formattedRate }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="border border-dashed border-slate-300 rounded-xl p-8 text-center">
                            <p class="text-sm font-semibold text-slate-600">
                                {{ __('There is no conversion rate data yet.') }}
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>