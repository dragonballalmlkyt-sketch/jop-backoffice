    <!-- Popup Modal for Session Success / Error -->
    @if (session('success') || session('error') || $errors->any())
        <div x-data="{ openPopup: true }"
             x-show="openPopup"
             x-transition
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-[1px] px-4"
             style="display: none;">
            <div @click.away="openPopup = false"
                 class="w-full max-w-sm bg-white border border-slate-200 rounded-2xl shadow-xl p-6 text-center">
                @if (session('success'))
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-slate-800">{{ session('success') }}</h3>
                @else
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-red-100 text-red-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                             stroke-width="2" stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-slate-800">Something went wrong</h3>
                @endif

                <button type="button"
                        @click="openPopup = false"
                        class="mt-5 inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition">
                    OK
                </button>
            </div>
        </div>
    @endif