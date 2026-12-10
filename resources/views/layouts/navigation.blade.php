<nav x-data="{ open: false }"
     class="bg-white border-b border-gray-100 sm:fixed sm:inset-y-0 sm:start-0 sm:z-30 sm:w-64 sm:border-b-0 sm:border-e sm:flex sm:flex-col">

    <!-- Top / Brand + Links Bar -->
    <div class="flex flex-row items-center gap-4 h-16 px-4 sm:h-auto sm:flex-col sm:items-stretch sm:overflow-y-auto sm:px-4 sm:pt-6 sm:flex-1">

        <!-- Logo + "My Work" -->
        <div class="shrink-0 flex items-center gap-2.5 sm:px-2 sm:pb-5 sm:border-b sm:border-gray-100">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 shrink-0">
                <x-application-logo class="block h-8 w-auto fill-current text-gray-800" />
                <span class="font-semibold text-base tracking-tight text-gray-800 whitespace-nowrap">Shaghalni</span>
            </a>
        </div>

        <!-- Navigation Links: Horizontal scrollable row on Mobile, Spaced column on Desktop -->
        <div class="flex flex-row items-center gap-5 min-w-0 flex-1 overflow-x-auto no-scrollbar py-1 sm:overflow-visible sm:flex-col sm:items-stretch sm:gap-3 sm:mt-4 sm:flex-1">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                        class="shrink-0 whitespace-nowrap sm:w-full sm:justify-start sm:px-3 sm:py-2 sm:rounded-lg">
                {{ __('Dashboard') }}
            </x-nav-link>

            
            @if(auth()->user()->role === 'company-owner')

                
                <x-nav-link :href="route('mycompany.show')" :active="request()->routeIs('mycompany.show')"
                            class="shrink-0 whitespace-nowrap sm:w-full sm:justify-start sm:px-3 sm:py-2 sm:rounded-lg">
                    {{ __('My Company') }}
                </x-nav-link>

            @endif


            <x-nav-link :href="route('job-applications.index')" :active="request()->routeIs('job-applications.*')"
                        class="shrink-0 whitespace-nowrap sm:w-full sm:justify-start sm:px-3 sm:py-2 sm:rounded-lg">
                {{ __('Jobs Applications') }}
            </x-nav-link>

            @if(auth()->user()->role === 'admin')

                
                <x-nav-link :href="route('job-categories.index')" :active="request()->routeIs('job-categories.*')"
                            class="shrink-0 whitespace-nowrap sm:w-full sm:justify-start sm:px-3 sm:py-2 sm:rounded-lg">
                    {{ __('Job Categories') }}
                </x-nav-link>

            @endif

            <x-nav-link :href="route('job-vacancies.index')" :active="request()->routeIs('job-vacancies.*')"
                        class="shrink-0 whitespace-nowrap sm:w-full sm:justify-start sm:px-3 sm:py-2 sm:rounded-lg">
                {{ __('Job Vacancies') }}
            </x-nav-link>

            @if(auth()->user()->role === 'admin')

                <x-nav-link :href="route('companies.index')" :active="request()->routeIs('companies.*')"
                            class="shrink-0 whitespace-nowrap sm:w-full sm:justify-start sm:px-3 sm:py-2 sm:rounded-lg">
                    {{ __('Companies') }}
                </x-nav-link>

                <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')"
                            class="shrink-0 whitespace-nowrap sm:w-full sm:justify-start sm:px-3 sm:py-2 sm:rounded-lg">
                    {{ __('Users') }}
                </x-nav-link>

            @endif
        </div>

        <!-- Mobile Account / Hamburger Toggle -->
        <div class="shrink-0 flex items-center sm:hidden">
            <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out whitespace-nowrap">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Desktop User Settings (Always visible at bottom of Sidebar) -->
    <div class="hidden sm:flex sm:flex-col sm:gap-1 sm:p-4 sm:border-t sm:border-gray-100 sm:bg-white">
        <div class="px-3 py-1">
            <div class="font-medium text-sm text-gray-800 truncate">{{ Auth::user()->name }}</div>
        </div>

        <a href="{{ route('profile.edit') }}"
           class="w-full flex items-center px-3 py-2 text-sm font-medium rounded-md text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition">
            {{ __('Profile') }}
        </a>

        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf

            <button type="submit"
                    class="w-full text-start flex items-center px-3 py-2 text-sm font-medium rounded-md text-red-600 hover:bg-red-50 hover:text-red-700 transition">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>

    <!-- Mobile Responsive Account Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-gray-200 bg-white">
        <div class="pt-4 pb-1">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>