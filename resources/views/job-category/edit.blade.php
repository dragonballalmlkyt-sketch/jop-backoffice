<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Job Category') }}
        </h2>
    </x-slot>


    <x-popup />

    <div class="pt-8 pb-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Edit Category Form Card -->
            <div class="bg-white border border-slate-200/90 shadow-sm rounded-xl p-5">
                <form method="POST" action="{{ route('job-categories.update', $category->id) }}" class="flex flex-col gap-4">
                    @csrf
                    @method('PUT')

                    <!-- 1. Input Row Alone -->
                    <div class="w-full">
                        <input type="text"
                               name="name"
                               value="{{ old('name', $category->name) }}"
                               placeholder="Enter category name"
                               class="w-full px-3.5 py-2 text-sm font-medium text-slate-700 bg-slate-50 hover:bg-white rounded-lg border border-slate-200/90 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">

                        @error('name')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 2. Actions Row Below: Edit on Right (Green), Cancel on Left (Red) -->
                    <div class="flex flex-row-reverse items-center justify-between sm:justify-start sm:flex-row-reverse gap-3">
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-1.5 px-4 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 rounded-lg shadow-sm transition shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                 stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                            </svg>
                            <span>Edit</span>
                        </button>

                        <a href="{{ route('job-categories.index') }}"
                           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-700 active:bg-red-800 rounded-lg shadow-sm transition shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                 stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                            <span>Cancel</span>
                        </a>
                    </div>
                </form>
            </div>

            <hr class="mt-6 border-slate-200">
        </div>
    </div>

</x-app-layout>