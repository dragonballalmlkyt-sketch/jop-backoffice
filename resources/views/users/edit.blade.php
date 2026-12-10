@php
    $roles = [
        'job_seeker' => __('Job Seeker'),
        'company-owner' => __('Company Owner'),
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('users.index') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 hover:text-blue-600 rounded-lg border border-slate-200 hover:border-blue-300 shadow-2xs transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                         stroke-width="2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    <span>{{ __('Back') }}</span>
                </a>

                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Edit User') }}
                </h2>
            </div>
        </div>
    </x-slot>

    <x-popup />

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="bg-white border border-slate-200/90 hover:border-blue-300 shadow-sm hover:shadow-md rounded-xl p-6 transition-all duration-200">
                    <div class="pb-4 mb-5 border-b border-slate-100">
                        <p class="text-xs font-medium uppercase tracking-wider text-slate-400">{{ __('User Form') }}</p>
                        <h3 class="text-lg font-semibold text-slate-800 mt-0.5">{{ __('Edit User Details') }}</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('Name') }} <span class="text-red-500">*</span>
                            </label>
                            <input id="name"
                                   type="text"
                                   name="name"
                                   value="{{ old('name', $user->name) }}"
                                   required
                                   placeholder="Enter user name"
                                   class="w-full px-3.5 py-2 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-white rounded-lg border border-slate-200/90 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('name')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="password" class="block text-sm font-medium text-slate-700">
                                    {{ __('Password') }}
                                </label>
                                <span class="text-xs font-medium text-slate-400">{{ __('Optional') }}</span>
                            </div>
                            <input id="password"
                                   type="password"
                                   name="password"
                                   placeholder="••••••••"
                                   class="w-full px-3.5 py-2 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-white rounded-lg border border-slate-200/90 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <p class="mt-1 text-xs text-slate-400">{{ __('Leave blank to keep current password.') }}</p>
                            @error('password')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Role (job_seeker / company-owner only) -->
                        <div>
                            <label for="role" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('Role') }} <span class="text-red-500">*</span>
                            </label>
                            <select id="role"
                                    name="role"
                                    required
                                    class="w-full px-3.5 py-2 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-white rounded-lg border border-slate-200/90 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 cursor-pointer">
                                @foreach ($roles as $value => $label)
                                    <option value="{{ $value }}" {{ trim((string) old('role', $user->role)) === $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Submit Actions -->
                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('users.index') }}"
                       class="px-4 py-2 text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 rounded-lg border border-slate-200 transition">
                        {{ __('Cancel') }}
                    </a>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-1.5 px-5 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 rounded-lg shadow-sm transition cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>{{ __('Update User') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>