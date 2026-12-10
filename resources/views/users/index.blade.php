@php
    $isArchived = request()->boolean('archived');

    $filteredUsers = collect($users ?? [])->reject(function ($user) {
        $roleValue = strtolower(trim((string) ($user->role ?? '')));

        $hasAdminRelationRole = method_exists($user, 'roles') && $user->relationLoaded('roles')
            ? $user->roles->contains(fn ($r) => strtolower(trim((string) ($r->name ?? ''))) === 'admin')
            : false;

        return $roleValue === 'admin' || $hasAdminRelationRole;
    });
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ __('Users') }}
                </h2>

                <div class="relative">
                    <select aria-label="Filter users"
                            onchange="if (this.value === 'archived') { window.location.href = '{{ route('users.index', ['archived' => 1]) }}'; } else { window.location.href = '{{ route('users.index') }}'; }"
                            class="appearance-none rounded-lg border border-slate-200 bg-slate-50/90 py-1.5 ps-3 pe-8 text-xs sm:text-sm font-medium text-slate-700 shadow-xs transition hover:border-blue-300 hover:bg-white focus:border-blue-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 cursor-pointer">
                        <option value="active" {{ !$isArchived ? 'selected' : '' }}>active</option>
                        <option value="archived" {{ $isArchived ? 'selected' : '' }}>archived</option>
                    </select>

                    <span class="pointer-events-none absolute inset-y-0 end-2.5 flex items-center text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                            <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                        </svg>
                    </span>
                </div>
            </div>
        </div>
    </x-slot>

    <x-popup />

    <div class="pt-8 pb-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @forelse ($filteredUsers as $user)
                @php
                    $roleDisplay = $user->role
                        ?? (method_exists($user, 'roles') && $user->relationLoaded('roles') ? $user->roles->pluck('name')->implode(', ') : null)
                        ?? __('Not specified');
                @endphp

                <div class="bg-white border border-slate-200/90 hover:border-blue-300 shadow-sm hover:shadow-md rounded-xl px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-all duration-200">
                    <!-- 1. Default User Icon + Name + Email + Role -->
                    <div class="flex flex-wrap items-center gap-4 min-w-0 flex-1">
                        <!-- Default User Icon -->
                        <div class="h-10 w-10 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-500 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                 stroke-width="1.8" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                        </div>

                        <!-- Name, Email, Role -->
                        <div class="flex flex-wrap items-center gap-x-6 gap-y-1.5 min-w-0">
                            <span class="text-base font-semibold text-slate-800 hover:text-blue-600 truncate transition-colors">
                                {{ $user->name }}
                            </span>

                            <span class="text-sm text-slate-600 truncate">
                                {{ $user->email }}
                            </span>

                            <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-medium text-blue-700 bg-blue-50 border border-blue-200/80 rounded-lg">
                                {{ $roleDisplay }}
                            </span>
                        </div>
                    </div>

                    <!-- 2. Actions: Edit Link + Archive/Restore Form -->
                    <div class="flex items-center gap-2.5 shrink-0">
                        @if(request()->routeIs('users.index') && !$isArchived)
                            <a href="{{ route('users.edit', $user) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-emerald-50 hover:text-emerald-700 rounded-lg border border-slate-200 hover:border-emerald-200 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-emerald-600">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>
                                <span>edit</span>
                            </a>

                            <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-amber-700 bg-amber-50 hover:bg-amber-100 rounded-lg border border-amber-200/90 transition cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-amber-600">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                    </svg>
                                    <span>archive</span>
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('users.restore', $user) }}" class="inline">
                                @csrf
                                @method('PUT')

                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm font-medium text-amber-700 bg-amber-50 hover:bg-amber-100 rounded-lg border border-amber-200/90 transition cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.8" stroke="currentColor" class="w-4 h-4 text-amber-600">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M4.5 12a7.5 7.5 0 0 1 15 0m-15 0a7.5 7.5 0 0 0 15 0m-15 0v3a2.25 2.25 0 0 0 2.25 2.25h9A2.25 2.25 0 0 0 18 15v-3m-9 0V4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 .125.504 1.125 1.125V12" />
                                    </svg>
                                    <span>restore</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white border border-dashed border-slate-300 rounded-xl p-10 text-center">
                    <p class="text-sm font-semibold text-slate-600">
                        {{ $isArchived ? __('There is no archived user yet.') : __('There is no user yet.') }}
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>