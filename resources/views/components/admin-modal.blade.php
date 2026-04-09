<!-- Generic Modal Component -->
<div 
    x-data="{ open: @entangle('{{ $modalId ?? 'modal' }}').defer }"
    @keydown.escape.window="open = false"
    class="relative z-50"
>
    <!-- Backdrop -->
    <div 
        x-show="open"
        @click="open = false"
        class="fixed inset-0 bg-black/50 transition-opacity duration-300"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    ></div>

    <!-- Modal Container -->
    <div 
        x-show="open"
        class="fixed inset-0 z-50 overflow-y-auto"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-4"
    >
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center">
            <!-- Modal Content -->
            <div 
                @click.stop
                class="relative bg-white rounded-lg shadow-xl max-w-md w-full p-6 text-left"
            >
                <!-- Close Button -->
                <button 
                    @click="open = false"
                    class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 focus:outline-none"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>

                <!-- Title -->
                @if(isset($title))
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ $title }}</h3>
                @endif

                <!-- Content -->
                <div>
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</div>
