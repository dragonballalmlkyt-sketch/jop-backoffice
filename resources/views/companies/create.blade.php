<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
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
                    {{ __('Create Company') }}
                </h2>
            </div>
        </div>
    </x-slot>

    <x-popup />

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('companies.store') }}" class="space-y-6">
                @csrf

                <!-- Section 1: Company Owner -->
                <div class="bg-white border border-slate-200/90 hover:border-blue-200 shadow-sm rounded-xl p-6 transition-colors">
                    <div class="pb-4 mb-5 border-b border-slate-100">
                        <p class="text-xs font-medium uppercase tracking-wider text-slate-400">{{ __('Step 1') }}</p>
                        <h3 class="text-lg font-semibold text-slate-800 mt-0.5">{{ __('Company Owner') }}</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <!-- Owner Name -->
                        <div>
                            <label for="owner_name" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('Name') }} <span class="text-red-500">*</span>
                            </label>
                            <input id="owner_name"
                                   type="text"
                                   name="owner_name"
                                   value="{{ old('owner_name') }}"
                                   
                                   placeholder="Enter owner name"
                                   class="w-full px-3.5 py-2 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-white rounded-lg border border-slate-200/90 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('owner_name')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Owner Email -->
                        <div>
                            <label for="owner_email" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('Email') }} <span class="text-red-500">*</span>
                            </label>
                            <input id="owner_email"
                                   type="email"
                                   name="owner_email"
                                   value="{{ old('owner_email') }}"
                                   
                                   placeholder="owner@company.com"
                                   class="w-full px-3.5 py-2 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-white rounded-lg border border-slate-200/90 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('owner_email')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Owner Password -->
                        <div>
                            <label for="owner_password" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('Password') }} <span class="text-red-500">*</span>
                            </label>
                            <input id="owner_password"
                                   type="password"
                                   name="owner_password"
                                   
                                   placeholder="••••••••"
                                   class="w-full px-3.5 py-2 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-white rounded-lg border border-slate-200/90 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('owner_password')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 2: Company Details -->
                <div class="bg-white border border-slate-200/90 hover:border-blue-200 shadow-sm rounded-xl p-6 transition-colors">
                    <div class="pb-4 mb-5 border-b border-slate-100">
                        <p class="text-xs font-medium uppercase tracking-wider text-slate-400">{{ __('Step 2') }}</p>
                        <h3 class="text-lg font-semibold text-slate-800 mt-0.5">{{ __('Company Details') }}</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Company Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('Company Name') }} <span class="text-red-500">*</span>
                            </label>
                            <input id="name"
                                   type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   
                                   placeholder="Enter company name"
                                   class="w-full px-3.5 py-2 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-white rounded-lg border border-slate-200/90 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('name')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Industry -->
                        <div>
                            <label for="industry" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('Industry') }} <span class="text-red-500">*</span>
                            </label>
                            <input id="industry"
                                   type="text"
                                   name="industry"
                                   value="{{ old('industry') }}"
                                   
                                   placeholder="e.g. Software, Healthcare, Finance"
                                   class="w-full px-3.5 py-2 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-white rounded-lg border border-slate-200/90 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('industry')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Address -->
                        <div>
                            <label for="address" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('Address') }} <span class="text-red-500">*</span>
                            </label>
                            <input id="address"
                                   type="text"
                                   name="address"
                                   value="{{ old('address') }}"
                                   
                                   placeholder="Enter company address"
                                   class="w-full px-3.5 py-2 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-white rounded-lg border border-slate-200/90 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('address')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Website (Optional) -->
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="website" class="block text-sm font-medium text-slate-700">
                                    {{ __('Website') }}
                                </label>
                                <span class="text-xs font-medium text-slate-400">{{ __('Optional') }}</span>
                            </div>
                            <input id="website"
                                   type="url"
                                   name="website"
                                   value="{{ old('website') }}"
                                   placeholder="https://example.com"
                                   class="w-full px-3.5 py-2 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-white rounded-lg border border-slate-200/90 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('website')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('companies.index') }}"
                       class="px-4 py-2 text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 rounded-lg border border-slate-200 transition">
                        {{ __('Cancel') }}
                    </a>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-1.5 px-5 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-lg shadow-sm transition cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>{{ __('Create Company') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>